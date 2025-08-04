const icons = document.querySelectorAll('.icon-js');

if (icons) {

  const tempBlock = document.createElement('div');
  tempBlock.className = `hidden
    relative
    absolute -top-1 -right-1 -bottom-1 -left-1
    flex items-center justify-center
    text-white cursor-pointer rounded-lg select-none
    bg-light-green-500-opacity-60 bg-blue-600-opacity-60 copy-info backdrop-blur-sm font-bold
  `;
  document.body.appendChild(tempBlock);


  icons.forEach((icon) => {
    icon.addEventListener('mouseenter', () => {
      if (icon.classList.contains('copied')) return;

      icon.classList.add('relative');

      const info = createInfoBlock('Copy SVG', 'bg-light-green-500-opacity-60');
      icon.append(info);
    });

    icon.addEventListener('mouseleave', () => {
      if (!icon.classList.contains('copied')) {
        removeInfoBlock(icon);
      }
    });

    icon.addEventListener('click', async () => {
      const svg = icon.querySelector('svg');
      if (!svg) return;

      const svgText = svg.outerHTML;

      try {
        if (navigator.clipboard && window.isSecureContext) {
          // Современный метод
          await navigator.clipboard.writeText(svgText);
        } else {
          // Fallback для http и старых браузеров
          const textarea = document.createElement('textarea');
          textarea.value = svgText;
          textarea.style.position = 'fixed';
          textarea.style.top = 0;
          textarea.style.left = 0;
          textarea.style.opacity = 0;
          document.body.appendChild(textarea);
          textarea.focus();
          textarea.select();
          document.execCommand('copy');
          document.body.removeChild(textarea);
        }

        icon.classList.add('copied');

        const info = icon.querySelector('.copy-info');
        if (info) {
          info.textContent = 'Copied!';
          info.classList.replace('bg-light-green-500-opacity-60', 'bg-blue-600-opacity-60');
        }

        setTimeout(() => {
          icon.classList.remove('copied');
          removeInfoBlock(icon);
        }, 1200);
      } catch (err) {
        console.error('Ошибка копирования: ' + err);
      }
    });
  });

  // 🔧 Вспомогательные функции
  function createInfoBlock(text, bgClass) {
    const div = document.createElement('div');
    div.textContent = text;
    div.className = `
  absolute -top-1 -right-1 -bottom-1 -left-1
  flex items-center justify-center
  text-white cursor-pointer rounded-lg select-none
  ${bgClass} copy-info backdrop-blur-sm font-bold
`.trim();
    return div;
  }

  function removeInfoBlock(icon) {
    const info = icon.querySelector('.copy-info');
    if (info) info.remove();
    icon.classList.remove('relative');
  }

  const searchInput = document.querySelector('.search-input-js');
  const sections = document.querySelectorAll('.mc-section-icons .mc-section');

  if (searchInput) {
    searchInput.addEventListener('input', () => {

      const filter = searchInput.value.trim().toLowerCase();

      icons.forEach((icon) => {
        const iconTitle = icon.querySelector('p').textContent.toLowerCase();

        if (!iconTitle.includes(filter)) {
          icon.classList.add('hidden');
        } else {
          icon.classList.remove('hidden');
        }

        sections.forEach((section) => {
          const hasVisibleIcons = section.querySelector('li:not(.hidden)');

          if (hasVisibleIcons) {
            section.classList.remove('hidden');
          } else {
            section.classList.add('hidden');
          }
        });

      });
    });
  }
}
