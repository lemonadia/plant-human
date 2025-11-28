
import './web-comps/splide';
import './web-comps/header';
import './web-comps/randomImage';



// set --scrollbar-width variable to scrollbar width
document.scrollingElement.style.setProperty('--scrollbar-width', (window.innerWidth - document.body.clientWidth) + 'px')

window.addEventListener('scroll', () => {
	document.documentElement.style.setProperty('--scroll-y', `${window.scrollY}px`);
});