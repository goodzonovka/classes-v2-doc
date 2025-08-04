// Функция копирования текста
function copyToClipboard(text, button) {
  if (navigator.clipboard && window.isSecureContext) {
    // Современный способ (работает в HTTPS)
    navigator.clipboard.writeText(text)
        .then(() => showCopySuccess(button))
        .catch((err) => {
          console.error('Ошибка копирования:', err);
          fallbackCopyToClipboard(text, button);
        });
  } else {
    // Резервный способ (для HTTP и старых браузеров)
    fallbackCopyToClipboard(text, button);
  }
}

function fallbackCopyToClipboard(text, button) {
  const textarea = document.createElement('textarea');
  textarea.value = text;
  textarea.style.position = 'fixed';
  textarea.style.top = 0;
  textarea.style.left = 0;
  textarea.style.opacity = 0;
  document.body.appendChild(textarea);
  textarea.focus();
  textarea.select();

  try {
    const successful = document.execCommand('copy');
    if (successful) {
      showCopySuccess(button);
    } else {
      console.error('Копирование не удалось');
    }
  } catch (err) {
    console.error('Ошибка при копировании:', err);
  }

  document.body.removeChild(textarea);
}


function showCopySuccess(button) {
  const iconCopy = button.querySelector('.icon-copy');
  const iconCheckCircle = button.querySelector('.icon-check-circle');

  button.classList.add('active');
  iconCopy.classList.add('hidden');
  iconCheckCircle.classList.remove('hidden');

  setTimeout(() => {
    iconCopy.classList.remove('hidden');
    iconCheckCircle.classList.add('hidden');
    button.classList.remove('active');
  }, 3000);
}

let editorsReadonly = document.querySelectorAll('.editor-readonly-js');

editorsReadonly.forEach((el) => {
  let codeContent = decodeHtmlEntities(el.innerHTML.trim());
  el.textContent = '';

  let editor = ace.edit(el);
  let theme = el.dataset.theme || 'monokai';

  editor.setTheme(`ace/theme/${theme}`);
  editor.setReadOnly(true);
  editor.renderer.setScrollMargin(16, 16);
  editor.session.setUseWorker(false);
  editor.session.setUseWrapMode(true);
  editor.session.setMode(`ace/mode/${el.dataset.lang || 'text'}`);
  editor.insert(codeContent, -1);

  // Установка разменра шрифта
  if (window.innerWidth < 359) {
    editor.setFontSize(12);
  } else if (window.innerWidth < 768) {
    editor.setFontSize(14);
  } else {
    editor.setFontSize(16);
  }

  let button = el.closest('.mc-section')?.querySelector('.copy-btn');
  if (button) {
    button.addEventListener('click', () => {
      if (button.classList.contains('active')) return false;
      copyToClipboard(editor.getValue(), button);
    });
  }
});

function decodeHtmlEntities(str) {
  let textarea = document.createElement('textarea');
  textarea.innerHTML = str;
  return textarea.value;
}
