import React, { useEffect, useRef, useState } from "react";

const API_BASE = import.meta.env.VITE_API_BASE_URL || "";

const VEHICLE_AREAS = [
  { value: "front_bumper", label: "Front Bumper" },
  { value: "rear_bumper", label: "Rear Bumper" },
  { value: "left_side", label: "Left Side" },
  { value: "right_side", label: "Right Side" },
  { value: "hood_windshield", label: "Hood & Windshield" },
  { value: "roof_trunk", label: "Roof & Trunk" },
];

const BOX_COLORS = {
  new_damage: "#dc2626", // Red: newly added
  uncertain: "#eab308",  // Yellow: manual review
  existing: "#64748b",   // Gray: pre-existing
};

function DetectionCanvas({ imageSrc, boxes, title }) {
  const canvasRef = useRef(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas || !imageSrc) return;
    const ctx = canvas.getContext("2d");
    const img = new Image();
    img.crossOrigin = "anonymous";
    img.onload = () => {
      canvas.width = img.naturalWidth;
      canvas.height = img.naturalHeight;
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.drawImage(img, 0, 0);

      const lineW = Math.max(2, Math.round(canvas.width / 320));
      const fontSize = Math.max(13, Math.round(canvas.width / 55));
      ctx.font = `700 ${fontSize}px system-ui, sans-serif`;

      (boxes || []).forEach((item) => {
        const [x1, y1, x2, y2] = item.box || [];
        if (x1 === undefined) return;
        const color = BOX_COLORS[item.status] || BOX_COLORS.existing;
        ctx.strokeStyle = color;
        ctx.lineWidth = lineW;
        ctx.strokeRect(x1, y1, x2 - x1, y2 - y1);

        const conf = item.after_score ?? item.score ?? 0;
        const tag = `${item.label} ${(conf * 100).toFixed(0)}%`;
        const textW = ctx.measureText(tag).width + 10;
        const textH = fontSize + 8;
        const ty = Math.max(textH, y1);
        ctx.fillStyle = color;
        ctx.fillRect(x1, ty - textH, textW, textH);
        ctx.fillStyle = item.status === "uncertain" ? "#0f172a" : "#ffffff";
        ctx.fillText(tag, x1 + 5, ty - 5);
      });
    };
    img.src = imageSrc;
  }, [imageSrc, boxes]);

  return (
    <div style={styles.canvasCard}>
      <div style={styles.canvasHeader}>{title}</div>
      {imageSrc ? (
        <canvas ref={canvasRef} style={styles.canvas} />
      ) : (
        <div style={styles.placeholder}>No image uploaded</div>
      )}
    </div>
  );
}

export default function InspectPage() {
  const [tenantId, setTenantId] = useState("tenant_1");
  const [orderId, setOrderId] = useState("order_1001");
  const [vehicleModel, setVehicleModel] = useState("Toyota Camry 2023");
  const [area, setArea] = useState("front_bumper");
  const [confidence, setConfidence] = useState(0.5);

  const [beforeFile, setBeforeFile] = useState(null);
  const [afterFile, setAfterFile] = useState(null);
  const [beforePreview, setBeforePreview] = useState("");
  const [afterPreview, setAfterPreview] = useState("");

  const [loading, setLoading] = useState(false);
  const [statusText, setStatusText] = useState("");
  const [error, setError] = useState("");
  const [result, setResult] = useState(null);

  const handleFileChange = (phase, file) => {
    if (!file) return;
    const url = URL.createObjectURL(file);
    if (phase === "before") {
      setBeforeFile(file);
      setBeforePreview(url);
    } else {
      setAfterFile(file);
      setAfterPreview(url);
    }
    setResult(null);
  };

  const uploadPhase = async (phase, file) => {
    const fd = new FormData();
    fd.append("tenant_id", tenantId.trim());
    fd.append("rental_order_id", orderId.trim());
    fd.append("vehicle_model", vehicleModel.trim());
    fd.append("area", area);
    fd.append("phase", phase);
    fd.append("confidence_threshold", String(confidence));
    fd.append("image", file);

    const res = await fetch(`${API_BASE}/api/inspect/upload`, { method: "POST", body: fd });
    const data = await res.json();
    if (!res.ok) throw new Error(data.detail || `Upload failed (${phase})`);
    return data.inspection_id;
  };

  const pollInspection = async (inspectionId) => {
    for (let i = 0; i < 60; i++) {
      const res = await fetch(
        `${API_BASE}/api/inspect/${encodeURIComponent(inspectionId)}?tenant_id=${encodeURIComponent(tenantId.trim())}`
      );
      const data = await res.json();
      if (!res.ok) throw new Error(data.detail || "Failed to fetch inspection status");
      if (data.status === "completed") return data;
      if (data.status === "failed") throw new Error(data.error || "Inference failed");
      await new Promise((r) => setTimeout(r, 1500));
    }
    throw new Error("Inference timed out");
  };

  const handleCompare = async (e) => {
    e.preventDefault();
    setError("");
    setResult(null);

    if (!beforeFile || !afterFile) {
      setError("Please upload both Before Rental and After Rental images of the same vehicle area.");
      return;
    }
    if (!vehicleModel.trim() || !tenantId.trim() || !orderId.trim()) {
      setError("Tenant ID, Rental Order ID, and Vehicle Model are required.");
      return;
    }

    setLoading(true);
    try {
      setStatusText("Uploading images...");
      const [beforeId, afterId] = await Promise.all([
        uploadPhase("before", beforeFile),
        uploadPhase("after", afterFile),
      ]);

      setStatusText("Running AI damage detection in background...");
      await Promise.all([pollInspection(beforeId), pollInspection(afterId)]);

      setStatusText("Comparing before & after detections (IoU)...");
      const cmpRes = await fetch(`${API_BASE}/api/inspect/compare`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          tenant_id: tenantId.trim(),
          before_inspection_id: beforeId,
          after_inspection_id: afterId,
          confidence_threshold: Number(confidence),
        }),
      });
      const cmpData = await cmpRes.json();
      if (!cmpRes.ok) throw new Error(cmpData.detail || "Comparison failed");

      setResult(cmpData);
      setStatusText("");
    } catch (err) {
      setError(err.message || "Unexpected error");
      setStatusText("");
    } finally {
      setLoading(false);
    }
  };

  const afterBoxes = result
    ? [...result.new_damages, ...result.uncertain, ...result.existing]
    : [];
  const beforeBoxes = result
    ? (result.before_detections || []).map((d) => ({ ...d, status: "existing" }))
    : [];

  return (
    <div style={styles.page}>
      <h1 style={styles.title}>AI Vehicle Damage Inspection</h1>
      <p style={styles.subtitle}>
        Capture the exact same vehicle area before and after rental. AI flags suspected changes for administrator review only (no automatic charging).
      </p>

      <form onSubmit={handleCompare} style={styles.form}>
        <div style={styles.grid4}>
          <label style={styles.label}>
            Tenant ID
            <input style={styles.input} value={tenantId} onChange={(e) => setTenantId(e.target.value)} required />
          </label>
          <label style={styles.label}>
            Rental Order ID
            <input style={styles.input} value={orderId} onChange={(e) => setOrderId(e.target.value)} required />
          </label>
          <label style={styles.label}>
            Vehicle Model
            <input
              style={styles.input}
              placeholder="e.g. Toyota Camry 2023"
              value={vehicleModel}
              onChange={(e) => setVehicleModel(e.target.value)}
              required
            />
          </label>
          <label style={styles.label}>
            Photographed Area (Must Match)
            <select style={styles.input} value={area} onChange={(e) => setArea(e.target.value)}>
              {VEHICLE_AREAS.map((a) => (
                <option key={a.value} value={a.value}>{a.label}</option>
              ))}
            </select>
          </label>
        </div>

        <div style={styles.grid2}>
          <div style={styles.uploadBox}>
            <strong>1. Before Rental Photo ({VEHICLE_AREAS.find((a) => a.value === area)?.label})</strong>
            <input
              type="file"
              accept="image/jpeg,image/png,image/webp"
              onChange={(e) => handleFileChange("before", e.target.files?.[0])}
            />
          </div>
          <div style={styles.uploadBox}>
            <strong>2. After Rental Photo ({VEHICLE_AREAS.find((a) => a.value === area)?.label})</strong>
            <input
              type="file"
              accept="image/jpeg,image/png,image/webp"
              onChange={(e) => handleFileChange("after", e.target.files?.[0])}
            />
          </div>
        </div>

        <div style={styles.actions}>
          <label style={{ display: "flex", alignItems: "center", gap: 8, fontSize: 13 }}>
            Confidence Threshold: <strong>{confidence.toFixed(2)}</strong>
            <input
              type="range"
              min="0.2"
              max="0.9"
              step="0.05"
              value={confidence}
              onChange={(e) => setConfidence(parseFloat(e.target.value))}
            />
          </label>
          <button type="submit" disabled={loading} style={styles.btn}>
            {loading ? statusText || "Processing..." : "Compare Before & After"}
          </button>
        </div>
      </form>

      {error && <div style={styles.error}>{error}</div>}

      <div style={styles.legend}>
        <span><i style={{ ...styles.dot, background: BOX_COLORS.new_damage }} /> Newly Added (IoU &lt; 0.30)</span>
        <span><i style={{ ...styles.dot, background: BOX_COLORS.uncertain }} /> Uncertain / Manual Review (0.30 - 0.50)</span>
        <span><i style={{ ...styles.dot, background: BOX_COLORS.existing }} /> Pre-Existing (IoU &gt; 0.50)</span>
      </div>

      <div style={styles.grid2}>
        <DetectionCanvas imageSrc={beforePreview} boxes={beforeBoxes} title="Before Rental (Pre-existing Baseline)" />
        <DetectionCanvas imageSrc={afterPreview} boxes={afterBoxes} title="After Rental (AI Comparison Overlay)" />
      </div>

      {result && (
        <div style={styles.tableWrap}>
          <div style={styles.disclaimer}>{result.disclaimer}</div>
          <table style={styles.table}>
            <thead>
              <tr>
                <th style={styles.th}>Damage Category</th>
                <th style={styles.th}>Before Confidence</th>
                <th style={styles.th}>After Confidence</th>
                <th style={styles.th}>IoU</th>
                <th style={styles.th}>Determination Result</th>
              </tr>
            </thead>
            <tbody>
              {afterBoxes.length === 0 ? (
                <tr>
                  <td colSpan={5} style={{ ...styles.td, textAlign: "center", color: "#64748b" }}>
                    No damages detected above confidence threshold.
                  </td>
                </tr>
              ) : (
                afterBoxes.map((row, idx) => (
                  <tr key={idx}>
                    <td style={styles.td}>{row.label}</td>
                    <td style={styles.td}>{row.before_score != null ? `${(row.before_score * 100).toFixed(1)}%` : "—"}</td>
                    <td style={styles.td}>{`${(row.after_score * 100).toFixed(1)}%`}</td>
                    <td style={styles.td}>{row.iou.toFixed(2)}</td>
                    <td style={styles.td}>
                      <span
                        style={{
                          padding: "3px 10px",
                          borderRadius: 999,
                          fontWeight: 700,
                          fontSize: 12,
                          color: row.status === "uncertain" ? "#0f172a" : "#fff",
                          background: BOX_COLORS[row.status],
                        }}
                      >
                        {row.status === "new_damage"
                          ? "Suspected New Damage"
                          : row.status === "uncertain"
                          ? "Uncertain (Manual Review)"
                          : "Pre-Existing"}
                      </span>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}

const styles = {
  page: { maxWidth: 1180, margin: "0 auto", padding: "24px 16px" },
  title: { margin: "0 0 6px", fontSize: 24, fontWeight: 800 },
  subtitle: { margin: "0 0 18px", color: "#475569", fontSize: 14 },
  form: { background: "#fff", border: "1px solid #e2e8f0", borderRadius: 14, padding: 18, marginBottom: 18 },
  grid4: { display: "grid", gridTemplateColumns: "repeat(auto-fit, minmax(210px, 1fr))", gap: 12, marginBottom: 14 },
  grid2: { display: "grid", gridTemplateColumns: "repeat(auto-fit, minmax(300px, 1fr))", gap: 14, marginBottom: 14 },
  label: { display: "flex", flexDirection: "column", gap: 6, fontSize: 12, fontWeight: 700, color: "#334155" },
  input: { padding: "9px 11px", borderRadius: 8, border: "1px solid #cbd5e1", fontSize: 14 },
  uploadBox: { display: "flex", flexDirection: "column", gap: 8, padding: 14, borderRadius: 10, border: "1.5px dashed #94a3b8", background: "#f8fafc", fontSize: 13 },
  actions: { display: "flex", flexWrap: "wrap", alignItems: "center", justifyContent: "space-between", gap: 12 },
  btn: { padding: "11px 22px", borderRadius: 10, border: "none", background: "#0b2a52", color: "#fff", fontWeight: 700, cursor: "pointer" },
  error: { padding: "10px 14px", borderRadius: 10, background: "#fee2e2", color: "#991b1b", marginBottom: 14, fontSize: 13, fontWeight: 600 },
  legend: { display: "flex", flexWrap: "wrap", gap: 16, marginBottom: 12, fontSize: 13, fontWeight: 600 },
  dot: { display: "inline-block", width: 11, height: 11, borderRadius: 3, marginRight: 6, verticalAlign: "middle" },
  canvasCard: { background: "#fff", border: "1px solid #e2e8f0", borderRadius: 14, overflow: "hidden" },
  canvasHeader: { padding: "10px 14px", fontWeight: 700, fontSize: 13, borderBottom: "1px solid #e2e8f0", background: "#f8fafc" },
  canvas: { width: "100%", height: "auto", display: "block" },
  placeholder: { padding: 48, textAlign: "center", color: "#94a3b8", fontSize: 13 },
  tableWrap: { background: "#fff", border: "1px solid #e2e8f0", borderRadius: 14, overflow: "hidden", marginTop: 14 },
  disclaimer: { padding: "10px 14px", background: "#fffbeb", color: "#92400e", borderBottom: "1px solid #fde68a", fontSize: 13, fontWeight: 600 },
  table: { width: "100%", borderCollapse: "collapse", fontSize: 13 },
  th: { textAlign: "left", padding: "10px 14px", background: "#f8fafc", borderBottom: "1px solid #e2e8f0", fontWeight: 700 },
  td: { padding: "10px 14px", borderBottom: "1px solid #f1f5f9" },
};
