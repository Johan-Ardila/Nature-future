
// Scripts
// 

window.addEventListener('DOMContentLoaded', event => {

    // Navbar shrink function
    var navbarShrink = function () {
        const navbarCollapsible = document.body.querySelector('#mainNav');
        if (!navbarCollapsible) {
            return;
        }
        if (window.scrollY === 0) {
            navbarCollapsible.classList.remove('navbar-shrink')
        } else {
            navbarCollapsible.classList.add('navbar-shrink')
        }

    };

    // Shrink the navbar 
    navbarShrink();

    // Shrink the navbar when page is scrolled
    document.addEventListener('scroll', navbarShrink);

    // Activate Bootstrap scrollspy on the main nav element
    const mainNav = document.body.querySelector('#mainNav');
    if (mainNav) {
        new bootstrap.ScrollSpy(document.body, {
            target: '#mainNav',
            rootMargin: '0px 0px -40%',
        });
    };

    // Collapse responsive navbar when toggler is visible
    const navbarToggler = document.body.querySelector('.navbar-toggler');
    const responsiveNavItems = [].slice.call(
        document.querySelectorAll('#navbarResponsive .nav-link')
    );
    responsiveNavItems.map(function (responsiveNavItem) {
        responsiveNavItem.addEventListener('click', () => {
            if (window.getComputedStyle(navbarToggler).display !== 'none') {
                navbarToggler.click();
            }
        });
    });

});   

// funcion para la checkbox de ver contraseña en los formularios

function showPassword() {
    var passwordInput = document.getElementById("password");
    var showPasswordCheckbox = document.getElementById("show-password");
    if (showPasswordCheckbox.checked) {
      passwordInput.type = "text";
    } else {
      passwordInput.type = "password";
    }
  } 

  // Goupbutton 

const upwardButton = document.querySelector('.goupbutton');

window.addEventListener('scroll', () => {
  if (window.scrollY <= 0) {
    upwardButton.classList.add('hidden');
  } else {
    upwardButton.classList.remove('hidden');
  }
}); 


document.addEventListener('DOMContentLoaded', function() {
  // Verifica si hay un parámetro de búsqueda en la URL
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.has('search-term')) {
      // Si hay un parámetro de búsqueda, desplázate a la sección de plantas
      const plantasSection = document.getElementById('plant-list');
      if (plantasSection) {
          plantasSection.scrollIntoView({ behavior: 'smooth' });
      }
  }
});