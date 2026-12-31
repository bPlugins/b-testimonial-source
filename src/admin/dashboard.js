/**
 * Dashboard entry point.
 *
 * Uses wp.element.createRoot rather than react-dom/client so the bundle needs no React
 * DOM dependency of its own — WordPress already ships one.
 */
import "./dashboard.scss";

import App from "./Components/App";
import { dashboardInfo } from "./utils/data";

const { createRoot } = wp.element;

document.addEventListener("DOMContentLoaded", () => {
  const el = document.getElementById("btstmDashboard");

  if (!el || !el.dataset.info) {
    return;
  }

  let info;

  try {
    info = JSON.parse(el.dataset.info);
  } catch (error) {
    return;
  }

  createRoot(el).render(<App {...dashboardInfo(info)} info={info} />);

  // The payload is read once; leaving it in the DOM only invites stale copies.
  el.removeAttribute("data-info");
});
