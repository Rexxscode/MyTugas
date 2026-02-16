(function(){
  'use strict';

  // DOM Elements
  const hamburger = document.getElementById('hamburger');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');
  const darkToggle = document.getElementById('darkToggle');

  // Sidebar Functions
  function openSidebar(){
    sidebar.classList.add('open');
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
  }
  
  function closeSidebar(){
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
    document.body.style.overflow = '';
  }

  // Sidebar Event Listeners
  if(hamburger){
    hamburger.addEventListener('click', function(){
      if(sidebar.classList.contains('open')) closeSidebar();
      else openSidebar();
    });
  }

  if (overlay) {
    overlay.addEventListener('click', closeSidebar);
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeSidebar();
  });

  // Dark Mode Functions
  function updateDarkToggleIcon() {
    const darkToggleIcon = document.querySelector('#darkToggle i');
    if (darkToggleIcon) {
      darkToggleIcon.className = document.body.classList.contains('dark') ? 'bi bi-sun' : 'bi bi-moon-stars';
    }
  }

  function initializeDarkMode() {
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const userPrefersDark = localStorage.getItem('todo_dark') === '1';
    
    if (userPrefersDark || (!localStorage.getItem('todo_dark') && systemPrefersDark)) {
      document.body.classList.add('dark');
      updateDarkToggleIcon();
    }
  }

  if(darkToggle){
    darkToggle.addEventListener('click', function(e){
      e.preventDefault();
      document.body.classList.toggle('dark');
      localStorage.setItem('todo_dark', document.body.classList.contains('dark') ? '1' : '0');
      updateDarkToggleIcon();
    });
  }

  // Toast Notification System
  window.showToast = function(message, type = 'success', duration = 4000) {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toast-message');
    const toastIcon = document.getElementById('toast-icon');
    
    if (!toast || !toastMessage) return;
    
    toastMessage.textContent = message;
    toast.className = `toast ${type}`;
    
    const icons = {
      success: 'OK',
      error: 'X',
      warning: '!',
      info: 'i'
    };
    
    toastIcon.textContent = icons[type] || 'OK';
    toast.style.display = 'flex';
    
    // Force reflow
    toast.offsetHeight;
    
    setTimeout(() => toast.classList.add('show'), 10);
    
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => toast.style.display = 'none', 400);
    }, duration);
  };

  // Navigation & Scrolling
  function initializeSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          const offset = 80;
          const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
          
          window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
          });
          
          if (window.innerWidth <= 1023) closeSidebar();
        }
      });
    });
  }

  // Form Handling
  function initializeFormHandlers() {
    // Enhanced loading states for forms
    document.querySelectorAll('form').forEach(form => {
      form.addEventListener('submit', function() {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn && !submitBtn.disabled) {
          const originalText = submitBtn.innerHTML;
          submitBtn.innerHTML = '<i class="bi bi-arrow-repeat spinner"></i> Memproses...';
          submitBtn.disabled = true;
          
          setTimeout(() => {
            if (submitBtn.disabled) {
              submitBtn.innerHTML = originalText;
              submitBtn.disabled = false;
              showToast('Permintaan habis waktu. Silakan coba lagi.', 'warning');
            }
          }, 8000);
        }
      });
    });

    // Form validation
    const forms = document.querySelectorAll('.modal-form');
    forms.forEach(form => {
      const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
      inputs.forEach(input => {
        input.addEventListener('blur', () => validateField(input));
        input.addEventListener('input', () => validateField(input));
      });
    });
  }

  function validateField(field) {
    if (field.checkValidity()) {
      field.classList.remove('is-invalid');
      field.classList.add('is-valid');
    } else {
      field.classList.remove('is-valid');
      field.classList.add('is-invalid');
    }
  }

  // Task Interactions
  function initializeTaskInteractions() {
    // Task completion animation
    document.querySelectorAll('form[action="Toggle.php"]').forEach(form => {
      form.addEventListener('submit', function(e) {
        const button = this.querySelector('button');
        const task = this.closest('.task');
        
        if (button) {
          button.style.transform = 'scale(0.8)';
          setTimeout(() => button.style.transform = 'scale(1)', 200);
        }
        
        if (task) {
          task.style.opacity = '0.7';
          task.style.transform = 'scale(0.98)';
        }
      });
    });

    // Task click feedback
    document.querySelectorAll('.task').forEach(task => {
      task.addEventListener('click', function(e) {
        if (!e.target.closest('button') && !e.target.closest('a') && !e.target.closest('input')) {
          this.style.transform = 'scale(0.98)';
          setTimeout(() => this.style.transform = '', 150);
        }
      });
    });

    // Keyboard navigation for tasks
    document.addEventListener('keydown', function(e) {
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        const tasks = Array.from(document.querySelectorAll('.task'));
        const currentTask = document.activeElement.closest('.task');
        
        if (currentTask) {
          e.preventDefault();
          const currentIndex = tasks.indexOf(currentTask);
          let nextIndex = e.key === 'ArrowDown' ? 
            Math.min(currentIndex + 1, tasks.length - 1) : 
            Math.max(currentIndex - 1, 0);
          
          const nextTask = tasks[nextIndex];
          const focusableElement = nextTask.querySelector('button, a, input');
          if (focusableElement) focusableElement.focus();
        }
      }
    });
  }

  // Modal & Upload Functionality
  function initializeModals() {
    // Profile Image Preview
    const profileImageInput = document.getElementById('profileImageInput');
    const profilePreview = document.getElementById('profilePreview');
    const filePreview = document.getElementById('filePreview');
    
    if (profileImageInput && profilePreview) {
      profileImageInput.addEventListener('change', handleProfileImageSelect);
    }
    
    // Profile avatar click to trigger file input
    const profileAvatar = document.querySelector('.profile-avatar-preview');
    if (profileAvatar && profileImageInput) {
      profileAvatar.addEventListener('click', () => profileImageInput.click());
    }
    
    // File upload area drag and drop
    const fileUploadArea = document.getElementById('fileUploadArea');
    if (fileUploadArea) initializeDragAndDrop(fileUploadArea, profileImageInput);

    // Initialize evidence uploads
    initializeEvidenceUploads();
  }

  function handleProfileImageSelect(e) {
    const file = e.target.files[0];
    const filePreview = document.getElementById('filePreview');
    const profilePreview = document.getElementById('profilePreview');
    
    if (!file) return;
    
    if (file.size > 5 * 1024 * 1024) {
      showToast('Ukuran file harus kurang dari 5MB', 'error');
      e.target.value = '';
      return;
    }
    
    if (!file.type.startsWith('image/')) {
      showToast('Silakan pilih file gambar', 'error');
      e.target.value = '';
      return;
    }
    
    const reader = new FileReader();
    reader.onload = function(e) {
      profilePreview.src = e.target.result;
      
      filePreview.innerHTML = `
        <div class="file-preview-item">
          <div class="file-preview-icon">
            <i class="bi bi-image"></i>
          </div>
          <div class="file-preview-info">
            <div class="file-preview-name">${file.name}</div>
            <div class="file-preview-size">${(file.size / 1024 / 1024).toFixed(2)} MB</div>
          </div>
          <button type="button" class="file-preview-remove" onclick="clearFilePreview()">
            <i class="bi bi-x"></i>
          </button>
        </div>
      `;
      filePreview.classList.add('show');
    };
    reader.readAsDataURL(file);
  }

  function initializeDragAndDrop(uploadArea, fileInput) {
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
      uploadArea.addEventListener(eventName, preventDefaults, false);
    });
    
    ['dragenter', 'dragover'].forEach(eventName => {
      uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
      uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
    });
    
    uploadArea.addEventListener('drop', function(e) {
      const dt = e.dataTransfer;
      const files = dt.files;
      fileInput.files = files;
      const event = new Event('change');
      fileInput.dispatchEvent(event);
    }, false);
  }

  // Evidence Upload System
  function initializeEvidenceUploads() {
    const evidenceUploadAreas = document.querySelectorAll('[id^="evidenceUploadArea"]');
    evidenceUploadAreas.forEach(area => {
      const taskId = area.id.replace('evidenceUploadArea', '');
      setupEvidenceUpload(taskId);
    });
  }

  function setupEvidenceUpload(taskId) {
    const uploadArea = document.getElementById(`evidenceUploadArea${taskId}`);
    const fileInput = document.getElementById(`evidenceInput${taskId}`);
    const preview = document.getElementById(`evidencePreview${taskId}`);
    const uploadBtn = document.getElementById(`uploadBtn${taskId}`);
    
    if (!uploadArea || !fileInput) return;
    
    uploadArea.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', (e) => handleEvidenceFileSelect(e, taskId));
    
    // Drag and drop handlers
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
      uploadArea.addEventListener(eventName, preventDefaults, false);
    });
    
    ['dragenter', 'dragover'].forEach(eventName => {
      uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
      uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
    });
    
    uploadArea.addEventListener('drop', function(e) {
      const dt = e.dataTransfer;
      const files = dt.files;
      fileInput.files = files;
      handleEvidenceFileSelect(e, taskId);
    }, false);
  }

  function handleEvidenceFileSelect(e, taskId) {
    const fileInput = document.getElementById(`evidenceInput${taskId}`);
    const preview = document.getElementById(`evidencePreview${taskId}`);
    const uploadBtn = document.getElementById(`uploadBtn${taskId}`);
    
    const file = fileInput.files[0];
    if (!file) return;
    
    if (file.size > 5 * 1024 * 1024) {
      showToast('Ukuran file harus kurang dari 5MB', 'error');
      fileInput.value = '';
      if (uploadBtn) uploadBtn.disabled = true;
      return;
    }
    
    if (!file.type.startsWith('image/')) {
      showToast('Silakan pilih file gambar', 'error');
      fileInput.value = '';
      if (uploadBtn) uploadBtn.disabled = true;
      return;
    }
    
    if (uploadBtn) uploadBtn.disabled = false;
    
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.innerHTML = `
        <div class="evidence-preview-content">
          <img src="${e.target.result}" alt="Preview" class="evidence-preview-image">
          <div class="evidence-preview-info">
            <strong>${file.name}</strong>
            <span>${(file.size / 1024 / 1024).toFixed(2)} MB</span>
          </div>
        </div>
      `;
      preview.classList.add('show');
    };
    reader.readAsDataURL(file);
  }

  // Topbar Functionality
  function initializeTopbar() {
    const searchForm = document.querySelector('.search-form');
    const searchInput = document.querySelector('.search-input');
    
    if (searchForm) {
      searchForm.addEventListener('submit', function() {
        const filterBtn = this.querySelector('.filter-btn');
        if (filterBtn) {
          const originalText = filterBtn.innerHTML;
          filterBtn.innerHTML = '<i class="bi bi-funnel"></i> Menerapkan...';
          filterBtn.disabled = true;
          
          setTimeout(() => {
            filterBtn.innerHTML = originalText;
            filterBtn.disabled = false;
          }, 2000);
        }
      });
    }
    
    if (searchInput) {
      let searchTimeout;
      searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
          if (this.value.length === 0 || this.value.length >= 3) {
            searchForm.submit();
          }
        }, 1000);
      });
    }
  }

  // Utility Functions
  function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
  }

  window.clearFilePreview = function() {
    const filePreview = document.getElementById('filePreview');
    const profileImageInput = document.getElementById('profileImageInput');
    
    if (filePreview) {
      filePreview.classList.remove('show');
      filePreview.innerHTML = '';
    }
    
    if (profileImageInput) profileImageInput.value = '';
  }

  window.focusAddTask = function() {
    const addFocus = document.getElementById('addFocus');
    if (addFocus) {
      addFocus.focus();
      const todoSection = document.getElementById('todo');
      if (todoSection) {
        todoSection.scrollIntoView({ 
          behavior: 'smooth',
          block: 'start'
        });
      }
    }
  }

  window.clearSearch = function() {
    const searchInput = document.querySelector('.search-input');
    const searchForm = document.querySelector('.search-form');
    
    if (searchInput) {
      searchInput.value = '';
      if (searchForm) searchForm.submit();
    }
  }

  window.handleFormError = function(form, error) {
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      const originalText = submitBtn.dataset.originalText || submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Gagal';
      submitBtn.style.background = 'var(--danger)';
      
      setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.style.background = '';
        submitBtn.disabled = false;
      }, 2000);
    }
    
    showToast(error || 'Terjadi kesalahan. Silakan coba lagi.', 'error');
  };

  window.copyToClipboard = async function(text) {
    try {
      await navigator.clipboard.writeText(text);
      showToast('Berhasil disalin ke clipboard!', 'success', 2000);
    } catch (err) {
      showToast('Gagal menyalin ke clipboard', 'error');
    }
  };

  // Animation & Performance
  function initializeAnimations() {
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    document.querySelectorAll('.stat, .kpi, .task, .card').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(el);
    });

    // Lazy loading for images
    document.querySelectorAll('img').forEach(img => {
      img.loading = 'lazy';
    });
  }

  function initializeFormFocus() {
    document.querySelectorAll('input, select, textarea').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
      });
    });
  }

  // Window resize handler
  function initializeResizeHandler() {
    let resizeTimer;
    window.addEventListener('resize', function() {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function() {
        if (window.innerWidth > 1023 && sidebar.classList.contains('open')) {
          closeSidebar();
        }
      }, 250);
    });
  }

  // Bootstrap Tooltips
  function initializeBootstrapTooltips() {
    if (typeof bootstrap !== 'undefined') {
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
    }
  }

  // Performance Monitoring
  function initializePerformanceMonitoring() {
    window.addEventListener('load', function() {
      const loadTime = performance.timing.domContentLoadedEventEnd - performance.timing.navigationStart;
      if (loadTime > 3000) {
        console.warn('Page load time is slow:', loadTime, 'ms');
      }
    });
  }

  // Auto-focus add task input
  function initializeAutoFocus() {
    window.addEventListener('load', function(){
      const el = document.getElementById('addFocus'); 
      if(el && window.innerWidth > 767) {
        setTimeout(() => el.focus(), 800);
      }
    });
  }

  // URL Message Handler
  function initializeUrlMessages() {
    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');
    const messageType = urlParams.get('type') || 'success';
    if (message) {
      showToast(decodeURIComponent(message), messageType);
    }
  }

  // Main Initialization
  function initializeApp() {
    initializeDarkMode();
    initializeSmoothScrolling();
    initializeFormHandlers();
    initializeTaskInteractions();
    initializeModals();
    initializeTopbar();
    initializeAnimations();
    initializeFormFocus();
    initializeResizeHandler();
    initializeBootstrapTooltips();
    initializePerformanceMonitoring();
    initializeAutoFocus();
    initializeUrlMessages();
  }

  // Start the application
  document.addEventListener('DOMContentLoaded', initializeApp);

})();
