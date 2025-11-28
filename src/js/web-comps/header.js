document.addEventListener('DOMContentLoaded', () => {
  const menuToggler = document.querySelector('[data-menu-toggler]');
  const navigation = document.querySelector('.header__nav');
  const header = document.querySelector('.header');
  const navLinks = header.querySelectorAll('a');

  menuToggler.addEventListener('click', () => {
    menuToggler.classList.toggle('active');
    navigation.classList.toggle('active');
  });

  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      menuToggler.classList.remove('active');
      navigation.classList.remove('active');
    });
  });

});