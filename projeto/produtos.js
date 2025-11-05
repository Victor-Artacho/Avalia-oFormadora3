const navItems = document.querySelectorAll('.nav-item');
    
  
  function setActiveNavItem() {
      const currentPath = window.location.pathname;
      navItems.forEach(item => {
          
          if (currentPath.includes(item.getAttribute('href'))) {
              item.classList.add('active');
          } else {
              item.classList.remove('active');
          }
      });
  }

  
  setActiveNavItem();