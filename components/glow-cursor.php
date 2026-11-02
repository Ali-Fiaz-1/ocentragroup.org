<!-- Glowing Cursor Component -->
<div id="glow-cursor"></div>

<style>
  #glow-cursor {
    position: fixed;
    top: 0;
    left: 0;
    width: 25px;
    height: 25px;
    pointer-events: none;
    border: 2px solid #3b82f6;
    border-radius: 50%;
    box-shadow: 0 0 10pxrgb(11, 41, 90);
    transition: transform 0.05s ease;
    z-index: 9999;
  }

  @media (max-width: 768px) {
    #glow-cursor {
      display: none;
    }
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const glowCursor = document.getElementById("glow-cursor");

    document.addEventListener("mousemove", (e) => {
      const x = e.clientX - 20; // half of width
      const y = e.clientY - 20; // half of height
      glowCursor.style.transform = `translate(${x}px, ${y}px)`;
    });
  });
</script>
