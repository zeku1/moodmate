/**
 * MoodMate — Chart.js Visualizations
 * Trend chart (user), mood distribution (admin), community trend (admin).
 */

document.addEventListener("DOMContentLoaded", () => {
  initMoodTrendChart();
  initMoodDistChart();
  initCommunityTrendChart();
});

/* ========== Color Helpers ========== */
const moodColors = {
  1: "#e74c3c", // Awful
  2: "#e67e22", // Bad
  3: "#f1c40f", // Okay
  4: "#2ecc71", // Good
  5: "#27ae60", // Great
};

const moodLabels = {
  1: "Awful 😢",
  2: "Bad 😟",
  3: "Okay 😐",
  4: "Good 😊",
  5: "Great 😄",
};

function getChartTheme() {
  const isDark = document.documentElement.getAttribute("data-theme") === "dark";
  return {
    textColor: isDark ? "#a0a0b8" : "#6c757d",
    gridColor: isDark ? "rgba(255,255,255,0.06)" : "rgba(0,0,0,0.06)",
  };
}

/* ========== User: Mood Trend Chart ========== */
function initMoodTrendChart() {
  const canvas = document.getElementById("moodTrendChart");
  if (!canvas || !window.moodChartData) return;

  const data = window.moodChartData;
  const theme = getChartTheme();

  const chart = new Chart(canvas, {
    type: "line",
    data: {
      labels: data.map((d) => {
        const date = new Date(d.log_date);
        return date.toLocaleDateString("en-US", {
          month: "short",
          day: "numeric",
        });
      }),
      datasets: [
        {
          label: "Mood Level",
          data: data.map((d) => d.mood_level),
          borderColor: "#6c63ff",
          backgroundColor: "rgba(108, 99, 255, 0.1)",
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: data.map(
            (d) => moodColors[d.mood_level] || "#6c63ff",
          ),
          pointBorderColor: "#fff",
          pointBorderWidth: 2,
          pointRadius: 6,
          pointHoverRadius: 8,
        },
        {
          label: "Intensity",
          data: data.map((d) => d.intensity / 2), // Scale 1-10 to 1-5 for overlay
          borderColor: "#f59e0b",
          backgroundColor: "rgba(245, 158, 11, 0.05)",
          borderWidth: 2,
          borderDash: [5, 5],
          fill: false,
          tension: 0.4,
          pointRadius: 3,
          pointHoverRadius: 5,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          labels: { color: theme.textColor, usePointStyle: true },
        },
        tooltip: {
          backgroundColor: "rgba(0,0,0,0.8)",
          titleColor: "#fff",
          bodyColor: "#fff",
          padding: 12,
          cornerRadius: 8,
          callbacks: {
            label: function (context) {
              if (context.datasetIndex === 0) {
                const level = context.raw;
                return `Mood: ${moodLabels[level] || level}`;
              }
              return `Intensity: ${(context.raw * 2).toFixed(0)}/10`;
            },
          },
        },
      },
      scales: {
        y: {
          min: 0,
          max: 5,
          ticks: {
            stepSize: 1,
            color: theme.textColor,
            callback: (val) => moodLabels[val] || "",
          },
          grid: { color: theme.gridColor },
        },
        x: {
          ticks: { color: theme.textColor },
          grid: { color: theme.gridColor },
        },
      },
    },
  });

  // Range toggle buttons
  document.querySelectorAll("[data-range]").forEach((btn) => {
    btn.addEventListener("click", async () => {
      document
        .querySelectorAll("[data-range]")
        .forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      const range = btn.dataset.range;
      try {
        const res = await fetch(`index.php?page=api/mood-data&range=${range}`);
        const newData = await res.json();

        chart.data.labels = newData.map((d) => {
          const date = new Date(d.log_date);
          return date.toLocaleDateString("en-US", {
            month: "short",
            day: "numeric",
          });
        });
        chart.data.datasets[0].data = newData.map((d) => d.mood_level);
        chart.data.datasets[0].pointBackgroundColor = newData.map(
          (d) => moodColors[d.mood_level] || "#6c63ff",
        );
        chart.data.datasets[1].data = newData.map((d) => d.intensity / 2);
        chart.update();
      } catch (err) {
        console.error("Failed to fetch mood data:", err);
      }
    });
  });
}

/* ========== Admin: Mood Distribution Chart ========== */
function initMoodDistChart() {
  const canvas = document.getElementById("moodDistChart");
  if (!canvas || !window.moodDistribution) return;

  const data = window.moodDistribution;
  const theme = getChartTheme();

  // Fill in missing mood levels
  const fullData = [1, 2, 3, 4, 5].map((level) => {
    const found = data.find((d) => d.mood_level == level);
    return found ? found.count : 0;
  });

  new Chart(canvas, {
    type: "doughnut",
    data: {
      labels: Object.values(moodLabels),
      datasets: [
        {
          data: fullData,
          backgroundColor: Object.values(moodColors),
          borderWidth: 3,
          borderColor:
            document.documentElement.getAttribute("data-theme") === "dark"
              ? "#1e1e35"
              : "#ffffff",
          hoverOffset: 10,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: "bottom",
          labels: { color: theme.textColor, usePointStyle: true, padding: 15 },
        },
        tooltip: {
          backgroundColor: "rgba(0,0,0,0.8)",
          padding: 12,
          cornerRadius: 8,
        },
      },
      cutout: "60%",
    },
  });
}

/* ========== Admin: Community Trend Chart ========== */
function initCommunityTrendChart() {
  const canvas = document.getElementById("communityTrendChart");
  if (!canvas || !window.dailyAverage) return;

  const data = window.dailyAverage;
  const theme = getChartTheme();

  new Chart(canvas, {
    type: "bar",
    data: {
      labels: data.map((d) => {
        const date = new Date(d.log_date);
        return date.toLocaleDateString("en-US", {
          month: "short",
          day: "numeric",
        });
      }),
      datasets: [
        {
          label: "Avg Mood",
          data: data.map((d) => d.avg_mood),
          backgroundColor: data.map((d) => {
            const level = Math.round(d.avg_mood);
            return moodColors[level] || "#6c63ff";
          }),
          borderRadius: 6,
          borderSkipped: false,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          labels: { color: theme.textColor },
        },
        tooltip: {
          backgroundColor: "rgba(0,0,0,0.8)",
          padding: 12,
          cornerRadius: 8,
          callbacks: {
            label: (ctx) =>
              `Avg Mood: ${ctx.raw} | ${ctx.dataset.data.length > ctx.dataIndex ? "" : ""}`,
          },
        },
      },
      scales: {
        y: {
          min: 0,
          max: 5,
          ticks: {
            stepSize: 1,
            color: theme.textColor,
            callback: (val) => moodLabels[val] || "",
          },
          grid: { color: theme.gridColor },
        },
        x: {
          ticks: {
            color: theme.textColor,
            maxRotation: 45,
          },
          grid: { display: false },
        },
      },
    },
  });
}
