# GeoParc SaaS — Production Engineering, Distributed Systems & SRE Architecture

This document maps every production systems, reliability, security, database, networking, and DevOps concept directly to its concrete implementation in **GeoParc SaaS v1.2.0**.

---

## 1. Traffic Management, Gateway & Edge
- **Reverse Proxy, Load Balancing & API Gateway:** `infra/nginx/geoparc.conf` & `docker-compose.yml` configure Nginx as a Reverse Proxy + L7 API Gateway with `least_conn` upstream load balancing, `keepalive 32`, strict `/api/` timeouts (`3s` connect / `15s` read), and path blocking for `.env`, `storage/`, `migrations/`, and `cli/`.
- **Rate Limiting & Backpressure:**
  - *Edge layer:* Nginx `limit_req_zone` (`30r/s` global, `5r/m` on `login.php`, `limit_conn_zone`).
  - *Application layer:* `function/core/rate_limiter.php` (`gp_rate_limit()`) enforces fixed-window counters in `sys_rate_limits`, emits `X-RateLimit-Limit`, `X-RateLimit-Remaining`, `X-RateLimit-Reset`, and returns HTTP `429` + `Retry-After` on `login.php`, `api/public_booking.php`, `api/v1/token.php`, `api/v1/export.php`, and `api/v1/webhooks.php`.
- **Caching, CDN, Edge Caching & Cache Invalidation:**
  - *App cache:* `function/core/cache.php` (`gp_cache_remember()` using temp-file + atomic `rename()` under `storage/cache/t_{tenantId}/`) with instant write-through invalidation (`gp_cache_invalidate_tenant()`).
  - *CDN / Edge:* `gp_send_public_cache_headers()` emits `Cache-Control: public, max-age=60, s-maxage=60, stale-while-revalidate=300` + `ETag` with `304 Not Modified` short-circuiting on `saas_home.php`; `infra/terraform/main.tf` defines CloudFront CDN + WAFv2.
- **Networking (DNS, TCP vs UDP, HTTP/2 & HTTP/3, gRPC, API Versioning):**
  - Nginx config enables HTTP/2 & HTTP/3 QUIC (`listen 443 quic reuseport` + `Alt-Svc` header — UDP-based QUIC eliminates TCP head-of-line blocking).
  - External APIs are versioned under `/api/v1/` and return `X-API-Version: 1.2.0`; internal high-throughput microservice hops (e.g. telematics GPS ingestion) use gRPC over HTTP/2 as documented in the multi-service topology.

---

## 2. Resilience, Concurrency & Asynchronous Messaging
- **Timeouts, Retries, Exponential Backoff & Circuit Breakers:**
  - `function/core/http_resilience.php` (`gp_safe_http_post()`): strict `3s` connect / `5s` total timeouts, zero redirects, consecutive-failure tracking in `sys_webhooks`, opening the circuit breaker (`circuit_open_until`) for 5 minutes after 5 consecutive failures.
  - `function/core/queue_events.php`: failed async jobs retry with exponential backoff (`pow(2, $attempts) * 15` seconds).
- **Idempotency & Distributed / Optimistic / Pessimistic Locking:**
  - `function/core/locking_idempotency.php`:
    - `gp_idempotency_check()` / `gp_idempotency_store()` deduplicates retried `POST` requests using `Idempotency-Key` in `sys_idempotency_keys`.
    - `gp_with_distributed_lock()` acquires MariaDB advisory lock (`GET_LOCK`/`RELEASE_LOCK`) around `book_car_{id}` in `api/public_booking.php`.
    - Pessimistic row locking (`SELECT ... FOR UPDATE`) + `gp_with_deadlock_retry()` catches SQLSTATE `40001` / error `1213` / `1205` and retries with exponential backoff + jitter.
    - Optimistic locking (`version = version + 1`) added to `contrat` and `vehicule` (`gp_optimistic_update()`).
- **Event-Driven Architecture, Pub/Sub, Message Queues, Dead Letter Queues, Saga Pattern & Webhooks:**
  - `gp_publish_event()` publishes domain events (`reservation.created`, `vehicle.returned`, `site.updated`, `tenant.provisioned`, `payment.recorded`) into `sys_job_queue` and fans out matching active `sys_webhooks` deliveries.
  - `cli/worker.php` atomically claims jobs; after `max_attempts`, failed jobs move to `sys_dead_letter_queue` (viewable and replayable in the **SRE & Cloud Ops** tab of `saas_dashboard.php`).
  - `gp_run_saga()` orchestrates multi-step workflows with reverse compensation callbacks.
  - Outbound webhooks sign JSON payloads with HMAC-SHA256 (`X-GeoParc-Signature-256` + `X-GeoParc-Timestamp`).
- **Real-Time Communication (SSE vs WebSockets vs Long Polling) & Cron Jobs:**
  - `api/sse_stream.php` implements **Server-Sent Events (`text/event-stream`)** with `session_write_close()` and `X-Accel-Buffering: no` (ideal for one-way SaaS Owner dashboard telemetry without requiring a separate stateful WebSocket daemon, while WebSockets suit bi-directional GPS/chat and Long Polling acts as legacy fallback).
  - `cli/cron.php` runs periodic subscription expiration and table/cache pruning; `infra/k8s/cronjob-backup.yaml` schedules CronJobs in Kubernetes.

---

## 3. Database Architecture, Scaling & Consistency
- **Database Migrations & Schema Versioning:** `migrations/V001__production_engineering_core.sql` + `cli/migrate.php` tracks applied versions and SHA-256 checksums in `schema_migrations`.
- **Indexing, Query Optimization & N+1 Elimination:** `cli/migrate.php` creates 9 composite indexes across `vehicule`, `contrat`, `client`, `agent`, and `saas_payments`. Analytics (`fleet_analytics.php`) and `saas_dashboard.php` use aggregated `LEFT JOIN` subqueries instead of N+1 loops.
- **Connection Pooling & Read Replicas:** `function/connection_BD/index.php` supports `PDO::ATTR_PERSISTENT`, strict `PDO::ATTR_TIMEOUT`, and `gp_db_read()` routing read-heavy queries to `DB_READ_HOST` with automatic failover to Primary.
- **Replication, Sharding, Partitioning, Leader Election, CAP & Eventual Consistency:**
  - **CP behavior** on financial & booking writes (Primary DB + distributed/row locks guarantee strong consistency and prevent double bookings).
  - **AP / Eventual Consistency** on read-replica analytics, cached storefront metrics, and asynchronous webhook propagation.
  - Horizontal **sharding key** is natively `tenant_id` across all 15 business tables; time-series tables (`sys_metrics`, `contrat`) partition cleanly by `RANGE (YEAR/MONTH)`.
- **Memory Leaks, Garbage Collection & Thread Safety:**
  - PHP-FPM isolates per-request state (thread/process safe by design); long-running `cli/worker.php` enforces a `64MB` memory cap with `gc_collect_cycles()` and graceful exit so Kubernetes/Supervisor restarts cleanly without leaking memory.

---

## 4. Security & Compliance
- **Secrets Management & Encryption at Rest / in Transit:** `.env` (git-ignored & Nginx-denied) + `aws_secretsmanager_secret` in Terraform; `gp_encrypt()`/`gp_decrypt()` use **AES-256-GCM** for webhook secrets and encrypted backups (`cli/backup.php`); TLS/HSTS enforced in transit.
- **IAM, OAuth2 Flow & JWT Key Rotation:**
  - 4-role + custom RBAC (`function/rbac.php`, `admin_roles.php`) + SaaS Owner isolation.
  - `api/v1/token.php` exchanges Enterprise `X-API-Key` for short-lived (`15m`) HS256 JWTs with `kid` header; `gp_jwt_verify()` supports dual-key rotation (`APP_KEY` + `APP_KEY_PREV`) with `±60s` clock-skew tolerance.
- **WAF, DDoS, CORS, CSRF, SQL Injection & SSRF:**
  - `gp_waf_inspect()` blocks null-bytes, stream wrappers (`php://`, `phar://`), and traversal; Nginx + Terraform `aws_wafv2_web_acl` handle L7 DDoS.
  - Strict CORS on `/api/v1/*`; CSRF tokens (`gp_csrf_field()`) on forms/APIs; PDO prepared statements prevent SQLi.
  - `gp_validate_outbound_url()` prevents **SSRF** by validating scheme, resolving DNS, and blocking RFC1918/loopback/link-local/metadata IPs before webhook delivery.

---

## 5. Cloud-Native Delivery, Observability & SRE Operations
- **Docker, Kubernetes, Helm, Terraform & CI/CD:**
  - `Dockerfile` (PHP 8.2 FPM + OPcache JIT + `HEALTHCHECK`), `docker-compose.yml`, `infra/k8s/*.yaml` (Deployment, HPA `min=3 max=20`, Canary Deployment, Service/Ingress, Backup CronJobs), `infra/helm/geoparc/`, `infra/terraform/main.tf`, and `.github/workflows/ci-cd.yml` (with Docker build caching, automated migrations, `--atomic` Helm rollback, and semantic versioning `1.2.0` in `composer.json`).
  - **Scaling & Serverless/Cold-Starts:** HPA scales horizontally (`Horizontal Scaling`) while `resources.limits` governs `Vertical Scaling`; PHP-FPM with pre-warmed workers + OPcache eliminates serverless cold-start latency spikes.
- **Health Checks, Observability, SLIs, SLOs & Error Budgets:**
  - `api/health.php` (`?probe=live` and `?probe=ready`) + `api/metrics.php` (Prometheus & JSON).
  - `function/core/observability.php` injects W3C `traceparent` / `X-Trace-Id`, writes redacted JSONL logs to `storage/logs/`, and computes **SLI Availability %**, **99.9% SLO**, **Error Budget Remaining**, and **P50/P95/P99 Tail Latency**.
- **Feature Flags, Canary / Blue-Green / Rollbacks:** `sys_feature_flags` + `gp_flag_enabled()` managed live in **SaaS Owner Console → SRE & Cloud Ops**; Helm `--atomic` + K8s `maxUnavailable: 0` guarantee zero-downtime rolling/canary releases and instant rollbacks.
- **Disaster Recovery, Chaos Engineering, Incidents, On-Call & Postmortems:**
  - `cli/backup.php` generates AES-256-GCM encrypted gzipped SQL dumps with SHA-256 verification and 14-day retention (`RPO <= 24h`, `RTO <= 15m` via multi-region Terraform standby).
  - **Chaos & Incident Runbook:**
    1. *Spike in P99 / 5xx:* Inspect `api/metrics.php` & `storage/logs/app-*.jsonl` filtered by `trace_id`.
    2. *Runaway Feature / Bad Release:* Disable feature flag (`rollout_pct=0`) in **SRE & Cloud Ops**, or execute `helm rollback geoparc`.
    3. *Downstream Webhook Outage:* Circuit breaker opens automatically; replay failed deliveries later via **Dead-Letter Queue → Réessayer**.
    4. *Postmortem Rule:* Blameless root-cause review within 48h documenting timeline, error-budget impact, and permanent regression prevention.
