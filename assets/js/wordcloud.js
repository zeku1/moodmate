/**
 * MoodMate — Word Cloud (CSS-based implementation)
 * The word cloud is rendered server-side as styled spans.
 * This file adds interactivity and dynamic sizing.
 */

document.addEventListener("DOMContentLoaded", () => {
  const container = document.getElementById("wordCloud");
  if (!container) return;

  const tags = container.querySelectorAll(".cloud-tag");
  if (!tags.length) return;

  // Add randomized rotation for a more organic look
  const rotations = [-15, -10, -5, 0, 0, 0, 5, 10, 15];
  tags.forEach((tag) => {
    const rotation = rotations[Math.floor(Math.random() * rotations.length)];
    tag.style.transform = `rotate(${rotation}deg)`;
    tag.style.display = "inline-block";

    // Randomize color from a curated palette
    const colors = [
      "#6c63ff",
      "#8b5cf6",
      "#ec4899",
      "#f59e0b",
      "#10b981",
      "#3b82f6",
      "#ef4444",
    ];
    tag.style.color = colors[Math.floor(Math.random() * colors.length)];
  });
});
