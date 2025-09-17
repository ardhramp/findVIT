<?php
header("Content-type: text/css"); // only needed if using PHP to generate CSS dynamically
?>

/* Body with full-screen background image */
body {
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
  background: linear-gradient(
                rgba(0,0,0,0.5), 
                rgba(0,0,0,0.5)
             ),  url("https://images.pexels.com/photos/29703226/pexels-photo-29703226.png") no-repeat center center;
  background-size: cover;  /* cover entire viewport */
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* Overlay for text readability */
.overlay {
  text-align: center;
  background: rgba(0, 0, 0, 0.4); /* semi-transparent dark overlay */
  padding: 40px;
  border-radius: 12px;
  backdrop-filter: blur(6px);
}

/* Headings and paragraph */
h2 {
  font-size: 20px;
  letter-spacing: 3px;
  margin: 0;
  color: white;
}

h1 {
  font-size: 60px;
  margin: 10px 0;
  font-weight: bold;
  color: white;
}

p {
  font-size: 20px;
  color: #eee;
  margin-bottom: 30px;
}

/* Button */
.btn {
  padding: 12px 28px;
  font-size: 16px;
  border: none;
  border-radius: 6px;
  background: white;
  color: #444;
  cursor: pointer;
  transition: 0.3s;
}

.btn:hover {
  background: #ddd;
}
