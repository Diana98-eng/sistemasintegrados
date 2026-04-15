document.addEventListener("DOMContentLoaded", function() {

  const app = document.getElementById("typewriter");

  const typewriter = new Typewriter(app, {
      loop: true,
      delay: 75
  });

  typewriter
  .typeString("💐 especial")
  .pauseFor(1500)
  .deleteAll()
  .typeString("🌸 inolvidable")
  .pauseFor(1500)
  .start();

});