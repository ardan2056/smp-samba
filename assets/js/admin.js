/**
 * SMP Sekolah Alam - Admin CMS JavaScript
 * Handles Image Preview, Modal Confirmations, Search Filter, Sidebar Toggle
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Live Image File Upload Preview
  const imageInput = document.querySelector('input[type="file"][data-preview]');
  if (imageInput) {
    const previewId = imageInput.dataset.preview;
    const previewContainer = document.getElementById(previewId);

    imageInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (file && previewContainer) {
        const reader = new FileReader();
        reader.onload = (event) => {
          previewContainer.innerHTML = `<img src="${event.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // 2. Confirmation Modal before Delete
  const modalOverlay = document.getElementById('confirmDeleteModal');
  const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
  const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
  let targetDeleteUrl = '';

  document.querySelectorAll('.btn-delete-confirm').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      targetDeleteUrl = btn.getAttribute('href');
      if (modalOverlay) {
        modalOverlay.classList.add('active');
      } else {
        if (confirm('Apakah Anda yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan.')) {
          window.location.href = targetDeleteUrl;
        }
      }
    });
  });

  if (cancelDeleteBtn && modalOverlay) {
    cancelDeleteBtn.addEventListener('click', () => {
      modalOverlay.classList.remove('active');
      targetDeleteUrl = '';
    });
  }

  if (confirmDeleteBtn && modalOverlay) {
    confirmDeleteBtn.addEventListener('click', () => {
      if (targetDeleteUrl) {
        window.location.href = targetDeleteUrl;
      }
    });
  }

  // 3. Client-side Real-time Search Filter for Admin Data Tables
  const tableSearchInput = document.getElementById('tableSearch');
  if (tableSearchInput) {
    tableSearchInput.addEventListener('keyup', () => {
      const value = tableSearchInput.value.toLowerCase();
      const rows = document.querySelectorAll('.admin-table tbody tr');

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(value)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
  }

  // 4. Sidebar Mobile Toggle & Collapsible Desktop Toggle
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
  const adminSidebar = document.querySelector('.admin-sidebar');

  if (sidebarToggle && adminSidebar) {
    sidebarToggle.addEventListener('click', (e) => {
      e.preventDefault();
      adminSidebar.classList.toggle('active');
    });
  }

  function toggleSidebarCollapse() {
    if (!adminSidebar) return;
    adminSidebar.classList.toggle('collapsed');
    const isCollapsed = adminSidebar.classList.contains('collapsed');
    localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? 'true' : 'false');
  }

  if (sidebarToggleBtn && adminSidebar) {
    sidebarToggleBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      toggleSidebarCollapse();
    });

    // Restore saved state
    if (localStorage.getItem('admin_sidebar_collapsed') === 'true') {
      adminSidebar.classList.add('collapsed');
    }
  }

  // 5. Scroll to Top Action Button
  const adminScrollTopBtn = document.getElementById('adminScrollTopBtn');
  if (adminScrollTopBtn) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 200) {
        adminScrollTopBtn.style.display = 'flex';
      } else {
        adminScrollTopBtn.style.display = 'none';
      }
    });

    adminScrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
});
