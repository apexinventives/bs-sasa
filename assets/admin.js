const sidebar = document.querySelector('.admin-sidebar');
document.querySelector('.admin-menu-toggle')?.addEventListener('click', () => sidebar?.classList.toggle('open'));
document.addEventListener('click', (event) => {
  if (sidebar?.classList.contains('open') && !sidebar.contains(event.target) && !event.target.closest('.admin-menu-toggle')) sidebar.classList.remove('open');
  const remove = event.target.closest('[data-remove-row]');
  if (remove) remove.closest('tr')?.remove();
  const add = event.target.closest('[data-add-row]');
  if (add) {
    const target = document.getElementById(add.dataset.addRow);
    const template = document.getElementById(add.dataset.addRow === 'class-rows' ? 'class-row-template' : add.dataset.addRow === 'paper-rows' ? 'paper-row-template' : 'highlight-row-template');
    if (target && template) {
      target.appendChild(template.content.cloneNode(true));
      target.lastElementChild?.querySelector('input')?.focus();
    }
  }
});
