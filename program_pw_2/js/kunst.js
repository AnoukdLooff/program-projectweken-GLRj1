const imageUrls = ["me-and-my-parrots.jpeg", "portrait-of-a-lady-in-white.jpeg", "portrait-of-natasha-gelman.jpeg", "self-portrait-with-monkey.jpeg", "self-portrait-with-necklace-of-thorns.jpeg", "self-­portrait-with-thorn-necklace-and-hummingbird.jpeg", "still-life-with-parrot-and-flag.jpeg", "the-broken-column.jpeg", "the-two-fridas.jpeg", "window-display-on-a-detroit-street.jpeg"];
const inhoudSlider = document.getElementById("images");

for (url in imageUrls) {
  const img = document.createElement("img");
  let imgUrl = imageUrls[url]
  img.setAttribute("src", "media/images/" + imgUrl);
  img.onclick = function () {
    showInCenter(img)
  };
  inhoudSlider.appendChild(img);
}


const images = document.querySelectorAll(".images img");
const centerImage = document.getElementById("center-image");
let currentIndex = 0;

function navigate(direction) {
  currentIndex = (currentIndex + direction + images.length) % images.length;
  updateSlider();
}

function updateSlider() {
  const radius = 250; 
  const angleIncrement = (2 * Math.PI) / images.length; 

  images.forEach((img, index) => {
    const angle = angleIncrement * ((index - currentIndex + images.length) % images.length); 
    const x = radius * Math.sin(angle); 
    const y = radius * Math.cos(angle); 

    img.style.transform = `translate(${x}px, ${-y}px)`; 
    img.style.zIndex = Math.round(y); 
    img.style.opacity = y > 0 ? 1 : 0; 
  });
}

function showInCenter(imgElement) {
  centerImage.src = imgElement.src;
}


updateSlider();

