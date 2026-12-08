import $ from 'jquery';
import * as bootstrap from 'bootstrap';

$(() => {
  // ----- Toast по кнопке «Загрузить» -----
 const toastEl = document.getElementById('liveToast');

if (toastEl) {
    const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { autohide: true, delay: 2000 });
    $('.load-btn').on('click', () => toast.show());
}
  setTimeout(() => $('.alert-success').fadeOut(500), 3000);

  // ----- Подсказки (popover) -----
  function initPopovers(root, container) {
    $(root).find('[data-bs-toggle="popover"]').each((i, el) => {
      new bootstrap.Popover(el, { container: container, trigger: 'hover focus' });
    });
  }

  function removePopovers() {
    $('#clubModalBody [data-bs-toggle="popover"]').each((i, el) => {
      const p = bootstrap.Popover.getInstance(el);
      if (p) p.dispose();
    });
  }

  // на странице одного клуба (show) подсказка есть сразу
  initPopovers(document, 'body');

  // ----- Модальное окно со списка клубов -----
  const modalEl = document.getElementById('clubModal');
  if (modalEl) {
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    const buttons = $('.details-btn').toArray();
    let current = 0;

    // открыть клуб с номером index: данные грузим с сервера (действие show)
    function openClub(index) {
      current = index;
      const btn = $(buttons[current]);

      removePopovers();
      $('#clubModalTitle').text(btn.data('name') + ' - Подробная информация');
      $('#clubModalBody').load(btn.data('url'), () => {
        initPopovers('#clubModalBody', '#clubModal');
      });
      modal.show();
    }

    buttons.forEach((b, i) => b.addEventListener('click', () => openClub(i)));
    modalEl.addEventListener('hide.bs.modal', removePopovers);

    // стрелки переключают клуб в открытом окне
    document.addEventListener('keydown', (e) => {
      if (!modalEl.classList.contains('show')) return;
      if (e.key === 'ArrowRight' && current < buttons.length - 1) openClub(current + 1);
      if (e.key === 'ArrowLeft' && current > 0) openClub(current - 1);
    });
  }

  // ----- Проверка форм (Bootstrap) -----
  $('.needs-validation').on('submit', function (e) {
    if (!this.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    this.classList.add('was-validated');
  });
});
