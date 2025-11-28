class RandomImage extends HTMLElement {
  constructor() {
    super();

    const images = this.querySelectorAll('.homepage__image');

    let currentIndex = parseInt(localStorage.getItem('imageIndex')) || 0;

    images.forEach((image, index) => {
      if (index === currentIndex) {
        image.style.opacity = '1'; // Show this image
      } else {
        image.style.opacity = '0'; // Hide all other images
      }
    });

    currentIndex = (currentIndex + 1) % images.length;
    localStorage.setItem('imageIndex', currentIndex);
  }
}

customElements.define('random-image', RandomImage);
