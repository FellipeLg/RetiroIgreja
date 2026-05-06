// UI utilities for notifications, loading, etc.

class UINotification {
  static show(message, type = 'info', duration = 3000) {
    const id = 'notification-' + Date.now();
    const bgColor = {
      success: 'bg-green-500',
      error: 'bg-red-500',
      warning: 'bg-yellow-500',
      info: 'bg-blue-500',
    }[type] || 'bg-blue-500';

    const html = `
      <div id="${id}" class="fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg fade-in z-50">
        <div class="flex items-center gap-2">
          <span>${message}</span>
          <button onclick="document.getElementById('${id}').remove()" class="ml-4 font-bold">&times;</button>
        </div>
      </div>
    `;

    document.body.insertAdjacentHTML('beforeend', html);

    if (duration > 0) {
      setTimeout(() => {
        const elem = document.getElementById(id);
        if (elem) elem.remove();
      }, duration);
    }
  }

  static success(message) {
    this.show(message, 'success');
  }

  static error(message) {
    this.show(message, 'error', 5000);
  }

  static warning(message) {
    this.show(message, 'warning');
  }

  static info(message) {
    this.show(message, 'info');
  }
}

class UILoader {
  static show() {
    const id = 'loader-overlay';
    if (document.getElementById(id)) return;

    const html = `
      <div id="${id}" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <div class="flex items-center gap-2">
            <div class="loading"></div>
            <span class="text-gray-700">Carregando...</span>
          </div>
        </div>
      </div>
    `;

    document.body.insertAdjacentHTML('beforeend', html);
  }

  static hide() {
    const elem = document.getElementById('loader-overlay');
    if (elem) elem.remove();
  }
}

class UIConfirm {
  static show(message, onConfirm, onCancel = null) {
    const id = 'confirm-modal-' + Date.now();

    const html = `
      <div id="${id}" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-sm w-full mx-4">
          <p class="text-gray-700 mb-6">${message}</p>
          <div class="flex gap-3">
            <button onclick="document.getElementById('${id}').remove(); ${onCancel ? 'onCancel()' : ''}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
              Cancelar
            </button>
            <button onclick="document.getElementById('${id}').remove(); ${onConfirm.toString()}" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
              Confirmar
            </button>
          </div>
        </div>
      </div>
    `;

    document.body.insertAdjacentHTML('beforeend', html);
  }
}

// Export utilities
const UI = {
  notify: UINotification,
  loader: UILoader,
  confirm: UIConfirm,
};
