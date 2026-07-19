/* ==========================================================================
   INTERACTIVE SVG CHART RENDERER FOR MARKET OVERVIEW & ANALYTICS
   Precision-styled SVG dynamic charts matching uploaded design specs
   ========================================================================== */

class ArtisanCharts {
  // Render Area Chart matching "Sales Performance" screenshot
  static renderSalesAreaChart(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const width = container.clientWidth || 550;
    const height = 220;

    const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Today'];
    const dataPoints = [1200, 1800, 1400, 2100, 1900, 2900, 3450];
    const maxVal = 4000;

    // Generate SVG path for smooth curves
    const points = dataPoints.map((val, idx) => {
      const x = (idx / (days.length - 1)) * (width - 60) + 30;
      const y = height - 40 - (val / maxVal) * (height - 60);
      return { x, y };
    });

    let pathD = `M ${points[0].x} ${points[0].y}`;
    for (let i = 0; i < points.length - 1; i++) {
      const p1 = points[i];
      const p2 = points[i + 1];
      const cx = (p1.x + p2.x) / 2;
      pathD += ` C ${cx} ${p1.y}, ${cx} ${p2.y}, ${p2.x} ${p2.y}`;
    }

    const areaD = `${pathD} L ${points[points.length - 1].x} ${height - 30} L ${points[0].x} ${height - 30} Z`;

    const svg = `
      <svg width="100%" height="${height}" viewBox="0 0 ${width} ${height}" style="overflow: visible;">
        <defs>
          <linearGradient id="salesGrad" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#C5D4CC" stop-opacity="0.6" />
            <stop offset="100%" stop-color="#FAF8F3" stop-opacity="0.0" />
          </linearGradient>
        </defs>

        <!-- Background Dotted Grid Lines -->
        <line x1="30" y1="${height - 30}" x2="${width - 30}" y2="${height - 30}" stroke="#ECE7DB" stroke-width="1" />
        <line x1="30" y1="${height - 100}" x2="${width - 30}" y2="${height - 100}" stroke="#ECE7DB" stroke-dasharray="4" stroke-width="1" />
        <line x1="30" y1="${height - 170}" x2="${width - 30}" y2="${height - 170}" stroke="#ECE7DB" stroke-dasharray="4" stroke-width="1" />

        <!-- Area Fill -->
        <path d="${areaD}" fill="url(#salesGrad)" />

        <!-- Smooth Line -->
        <path d="${pathD}" fill="none" stroke="#A3B8AD" stroke-width="3.5" stroke-linecap="round" />

        <!-- Highlight Point on Today -->
        <circle cx="${points[points.length - 1].x}" cy="${points[points.length - 1].y}" r="6" fill="#C84B24" />

        <!-- Day X-Axis Labels -->
        ${days.map((day, i) => `
          <text x="${points[i].x}" y="${height - 8}" text-anchor="middle" fill="#63756A" font-size="12" font-weight="600">${day}</text>
        `).join('')}
      </svg>
    `;

    container.innerHTML = svg;
  }

  // Render Donut Chart matching "Inventory Mix" screenshot
  static renderInventoryDonut(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const size = 180;
    const strokeWidth = 22;
    const center = size / 2;
    const radius = center - strokeWidth;
    const circum = 2 * Math.PI * radius;

    // Data slices: Produce 45%, Bakery 25%, Dairy 15%, Pantry 15%
    const slices = [
      { color: '#052E1C', pct: 0.45 },
      { color: '#C84B24', pct: 0.25 },
      { color: '#DA9C28', pct: 0.15 },
      { color: '#A3B8AD', pct: 0.15 }
    ];

    let offset = 0;
    const svgSlices = slices.map(s => {
      const strokeDasharray = `${s.pct * circum} ${circum}`;
      const strokeDashoffset = -offset;
      offset += s.pct * circum;
      return `
        <circle cx="${center}" cy="${center}" r="${radius}" 
          fill="transparent" 
          stroke="${s.color}" 
          stroke-width="${strokeWidth}" 
          stroke-dasharray="${strokeDasharray}" 
          stroke-dashoffset="${strokeDashoffset}" 
          transform="rotate(-90 ${center} ${center})" />
      `;
    }).join('');

    const svg = `
      <div style="display: flex; align-items: center; justify-content: center; position: relative;">
        <svg width="${size}" height="${size}" viewBox="0 0 ${size} ${size}">
          ${svgSlices}
        </svg>
        <div style="position: absolute; text-align: center;">
          <span style="font-size: 1.6rem; font-weight: 800; color: #162A21; display: block; line-height: 1;">84%</span>
          <span style="font-size: 0.72rem; font-weight: 700; color: #63756A; text-transform: uppercase;">In Stock</span>
        </div>
      </div>
    `;

    container.innerHTML = svg;
  }
}
