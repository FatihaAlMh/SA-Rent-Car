import React from "react";
import { Navigate, Route, Routes } from "react-router-dom";
import InspectPage from "./pages/InspectPage";

export default function App() {
  return (
    <Routes>
      <Route path="/inspect" element={<InspectPage />} />
      <Route path="*" element={<Navigate to="/inspect" replace />} />
    </Routes>
  );
}
