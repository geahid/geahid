// shapes
var c1 = document.getElementById("shapes").getContext("2d");

c1.fillStyle = "teal";
c1.fillRect(20, 20, 100, 80);

c1.strokeStyle = "black";
c1.lineWidth = 3;
c1.strokeRect(140, 20, 100, 80);

c1.beginPath();
c1.arc(310, 60, 40, 0, Math.PI * 2);
c1.fillStyle = "orange";
c1.fill();

// animation: ball bouncing left and right
var canvas = document.getElementById("anim");
var ctx = canvas.getContext("2d");
var x = 30;
var speed = 3;

function loop() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  x += speed;
  if (x > canvas.width - 20 || x < 20) speed = -speed;

  ctx.beginPath();
  ctx.arc(x, 75, 20, 0, Math.PI * 2);
  ctx.fillStyle = "crimson";
  ctx.fill();

  requestAnimationFrame(loop);
}
loop();
