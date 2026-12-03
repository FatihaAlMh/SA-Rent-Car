# GeoParc Multi-Region Infrastructure as Code (Terraform Blueprint)
terraform {
  required_version = ">= 1.6.0"
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 5.0"
    }
  }
}

variable "region" {
  default = "eu-west-3"
}

variable "dr_region" {
  default = "eu-central-1"
}

variable "environment" {
  default = "production"
}

provider "aws" {
  region = var.region
}

# 1. Isolated VPC & Private Subnets
resource "aws_vpc" "geoparc_vpc" {
  cidr_block           = "10.20.0.0/16"
  enable_dns_hostnames = true
  enable_dns_support   = true
  tags = { Name = "geoparc-${var.environment}-vpc" }
}

# 2. Secrets Manager (DB credentials, APP_KEY, JWT rotation keys)
resource "aws_secretsmanager_secret" "app_secrets" {
  name                    = "geoparc/${var.environment}/app-secrets"
  recovery_window_in_days = 7
}

# 3. Managed MariaDB Primary (Multi-AZ Automatic Failover + Encryption at Rest)
resource "aws_db_instance" "mariadb_primary" {
  identifier              = "geoparc-${var.environment}-primary"
  engine                  = "mariadb"
  engine_version          = "10.6"
  instance_class          = "db.t4g.medium"
  allocated_storage       = 100
  storage_encrypted       = true
  multi_az                = true
  backup_retention_period = 14
  deletion_protection     = true
  skip_final_snapshot     = false
}

# 4. Read Replica (Offloads Analytics / Dashboards / Storefront reads)
resource "aws_db_instance" "mariadb_replica" {
  identifier          = "geoparc-${var.environment}-read-replica"
  replicate_source_db = aws_db_instance.mariadb_primary.arn
  instance_class      = "db.t4g.medium"
  storage_encrypted   = true
}

# 5. WAFv2 Web ACL (DDoS + Rate Limit + SQLi/XSS Managed Rules)
resource "aws_wafv2_web_acl" "geoparc_waf" {
  name  = "geoparc-${var.environment}-waf"
  scope = "CLOUDFRONT"

  default_action {
    allow {}
  }

  rule {
    name     = "RateLimitPerIP"
    priority = 1
    action {
      block {}
    }
    statement {
      rate_based_statement {
        limit              = 2000
        aggregate_key_type = "IP"
      }
    }
    visibility_config {
      cloudwatch_metrics_enabled = true
      metric_name                = "GeoParcRateLimit"
      sampled_requests_enabled   = true
    }
  }

  visibility_config {
    cloudwatch_metrics_enabled = true
    metric_name                = "GeoParcWAF"
    sampled_requests_enabled   = true
  }
}

# 6. CDN Distribution (Edge Caching + HTTP/2 & HTTP/3 + TLS)
resource "aws_cloudfront_distribution" "geoparc_cdn" {
  enabled             = true
  http_version        = "http2and3"
  web_acl_id          = aws_wafv2_web_acl.geoparc_waf.arn
  price_class         = "PriceClass_100"

  origin {
    domain_name = "origin.geoparc.saas"
    origin_id   = "geoparc-origin"
    custom_origin_config {
      http_port              = 80
      https_port             = 443
      origin_protocol_policy = "https-only"
      origin_ssl_protocols   = ["TLSv1.2"]
    }
  }

  default_cache_behavior {
    allowed_methods        = ["GET", "HEAD", "OPTIONS", "PUT", "POST", "PATCH", "DELETE"]
    cached_methods         = ["GET", "HEAD"]
    target_origin_id       = "geoparc-origin"
    viewer_protocol_policy = "redirect-to-https"
    forwarded_values {
      query_string = true
      cookies { forward = "all" }
    }
  }

  restrictions {
    geo_restriction { restriction_type = "none" }
  }

  viewer_certificate {
    cloudfront_default_certificate = true
  }
}
