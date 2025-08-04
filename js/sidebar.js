document.addEventListener('DOMContentLoaded', function () {
  const pageTitle = document.title.trim();
  const sidebarLinks = document.querySelectorAll('.mc-sidebar-nav a');

  sidebarLinks.forEach((link) => {
    if (link.textContent.trim() === pageTitle) {
      link.classList.add('active');
    }
  });

  const sections = document.querySelectorAll('.mc-section');
  const sidebarSectionsLink = document.querySelectorAll('.mc-sidebar-sections a');

  setActiveSectionLink();

  window.addEventListener('scroll', setActiveSectionLink);

  function setActiveSectionLink() {
    if (!document.querySelector('.mc-section h2[id]')) return;

    sidebarSectionsLink.forEach((link) => link.classList.remove('active'));

    sections.forEach((section) => section.classList.remove('active'));

    for (const section of sections) {
      if (section.getBoundingClientRect().top + section.offsetHeight / 2 >= 0) {
        const sectionTitleId = section.querySelector('h2[id]').getAttribute('id');
        document.querySelector(`a[href='#${sectionTitleId}']`)?.classList.add('active');
        section.classList.add('active');
        break;
      }
    }
  }
});
