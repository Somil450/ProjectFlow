/* ============================================================
   ProjectFlow — Kanban Board JS
   Drag-and-drop using HTML5 DnD API
   ============================================================ */

(function() {
  'use strict';

  let draggedCard = null;
  let draggedTaskId = null;
  let sourceColumn = null;

  function init() {
    initDragAndDrop();
    initQuickAdd();
    initTaskModal();
    initFilters();
  }

  // ── Drag & Drop ───────────────────────────────────────────
  function initDragAndDrop() {
    refreshDraggables();
  }

  function refreshDraggables() {
    document.querySelectorAll('.task-card').forEach(card => {
      card.setAttribute('draggable', 'true');
      card.addEventListener('dragstart', onDragStart);
      card.addEventListener('dragend', onDragEnd);
    });

    document.querySelectorAll('.kanban-tasks').forEach(col => {
      col.addEventListener('dragover', onDragOver);
      col.addEventListener('dragleave', onDragLeave);
      col.addEventListener('drop', onDrop);
    });
  }

  function onDragStart(e) {
    draggedCard   = this;
    draggedTaskId = this.dataset.taskId;
    sourceColumn  = this.closest('.kanban-tasks');
    this.classList.add('dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', draggedTaskId);
  }

  function onDragEnd(e) {
    if (draggedCard) draggedCard.classList.remove('dragging');
    document.querySelectorAll('.kanban-tasks.drag-over').forEach(c => c.classList.remove('drag-over'));
    draggedCard = null;
  }

  function onDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    this.classList.add('drag-over');
  }

  function onDragLeave(e) {
    if (!this.contains(e.relatedTarget)) {
      this.classList.remove('drag-over');
    }
  }

  async function onDrop(e) {
    e.preventDefault();
    this.classList.remove('drag-over');

    const targetCol  = this;
    const newStatus  = targetCol.dataset.status;
    const taskId     = e.dataTransfer.getData('text/plain');

    if (!taskId || !newStatus) return;

    // Calculate position in target column
    const cards      = [...targetCol.querySelectorAll('.task-card:not(.dragging)')];
    let position     = cards.length;

    // Insert card visually
    if (draggedCard) {
      targetCol.appendChild(draggedCard);
      // Update count badges
      updateColCounts();
    }

    // Persist to server
    try {
      await apiFetch(`/api/tasks/${taskId}/move`, {
        method: 'POST',
        body: JSON.stringify({ status: newStatus, position }),
      });
    } catch(err) {
      // Revert on failure
      if (sourceColumn && draggedCard) {
        sourceColumn.appendChild(draggedCard);
        updateColCounts();
      }
      Toast.error('Failed to move task', 'Please try again.');
    }
  }

  function updateColCounts() {
    document.querySelectorAll('.kanban-column').forEach(col => {
      const count = col.querySelectorAll('.task-card').length;
      const badge = col.querySelector('.col-count');
      if (badge) badge.textContent = count;
    });
  }

  // ── Quick Add Task ────────────────────────────────────────
  function initQuickAdd() {
    document.querySelectorAll('.quick-add-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const form = btn.nextElementSibling;
        if (form && form.classList.contains('quick-add-form')) {
          form.classList.toggle('show');
          if (form.classList.contains('show')) {
            form.querySelector('input[name="title"]')?.focus();
          }
        }
      });
    });

    document.querySelectorAll('.quick-add-form').forEach(form => {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const titleInput = form.querySelector('input[name="title"]');
        const title      = titleInput?.value.trim();
        const status     = form.dataset.status;
        const projectId  = form.dataset.projectId;

        if (!title) return;

        const body = new FormData();
        body.append('title',      title);
        body.append('status',     status);
        body.append('project_id', projectId);
        body.append('_csrf',      getCsrfToken());

        try {
          const data = await fetch('/tasks/create', { method: 'POST', body }).then(r => r.json()).catch(() => null);

          if (data && data.task) {
            const card = createTaskCard(data.task);
            const col  = form.closest('.kanban-tasks');
            if (col) col.appendChild(card);
            initDragAndDrop();
            updateColCounts();
            titleInput.value = '';
            form.classList.remove('show');
            Toast.success('Task created', `"${title}" added to ${status.replace('_',' ')}`);
          } else {
            throw new Error('Invalid response');
          }
        } catch(err) {
          // Fall back to full page submit
          form.submit();
        }
      });

      // Cancel on ESC
      form.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') form.classList.remove('show');
      });
    });
  }

  function createTaskCard(task) {
    const card = document.createElement('div');
    card.className = 'task-card fade-in';
    card.dataset.taskId = task.id;
    card.setAttribute('draggable', 'true');

    const priorityClass = { critical:'priority-critical', high:'priority-high', medium:'priority-medium', low:'priority-low' }[task.priority] || '';
    const isOverdue     = task.due_date && new Date(task.due_date) < new Date();

    card.innerHTML = `
      <div class="task-card-title">${escHtml(task.title)}</div>
      <div class="task-card-footer">
        <span class="due-date ${isOverdue ? 'overdue' : ''}">
          ${task.due_date ? `<i class="bi bi-calendar3"></i> ${formatDate(task.due_date)}` : ''}
        </span>
        <span class="priority-dot ${priorityClass}"></span>
      </div>
    `;

    card.addEventListener('click', () => openTaskDetail(task.id));
    card.addEventListener('dragstart', onDragStart);
    card.addEventListener('dragend', onDragEnd);

    return card;
  }

  function formatDate(dateStr) {
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
  }

  // ── Task Detail Modal ────────────────────────────────────
  function initTaskModal() {
    // Task card click → navigate to task detail page
    document.querySelectorAll('.task-card').forEach(card => {
      card.addEventListener('click', () => {
        const id = card.dataset.taskId;
        if (id) window.location.href = `/tasks/${id}`;
      });
    });
  }

  function openTaskDetail(taskId) {
    window.location.href = `/tasks/${taskId}`;
  }

  // ── Filters ──────────────────────────────────────────────
  function initFilters() {
    const filterForm = document.getElementById('board-filter-form');
    if (filterForm) {
      filterForm.querySelectorAll('select, input').forEach(el => {
        el.addEventListener('change', () => filterForm.submit());
      });
    }
  }

  // ── Init on DOM ready ────────────────────────────────────
  document.addEventListener('DOMContentLoaded', init);

})();
