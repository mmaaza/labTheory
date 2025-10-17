<?php
/**
 * Modal Component
 * 
 * Usage:
 * <?php 
 * $modal_id = 'loginModal';
 * $modal_title = 'Login';
 * $modal_content = 'components/login-form.php';
 * include 'components/modal.php'; 
 * ?>
 */

$modal_id = $modal_id ?? 'modal';
$modal_title = $modal_title ?? 'Modal Title';
$modal_size = $modal_size ?? 'md'; // sm, md, lg, xl
$modal_content = $modal_content ?? '';
$modal_footer = $modal_footer ?? '';
?>

<div id="<?php echo $modal_id; ?>" class="modal" role="dialog" aria-labelledby="<?php echo $modal_id; ?>Title" aria-hidden="true">
    <div class="modal__backdrop" data-modal-close></div>
    
    <div class="modal__container modal__container--<?php echo $modal_size; ?>">
        <div class="modal__content">
            <div class="modal__header">
                <h2 id="<?php echo $modal_id; ?>Title" class="modal__title"><?php echo $modal_title; ?></h2>
                <button type="button" class="modal__close" data-modal-close aria-label="Close modal">
                    <svg class="modal__close-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            
            <div class="modal__body">
                <?php if ($modal_content): ?>
                    <?php include $modal_content; ?>
                <?php endif; ?>
            </div>
            
            <?php if ($modal_footer): ?>
                <div class="modal__footer">
                    <?php echo $modal_footer; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: var(--z-modal);
    display: none;
    align-items: center;
    justify-content: center;
    padding: var(--spacing-4);
}

.modal--open {
    display: flex;
}

.modal__backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.modal__container {
    position: relative;
    width: 100%;
    max-width: 500px;
    max-height: 90vh;
    background-color: var(--color-white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-xl);
    overflow: hidden;
    transform: scale(0.9);
    transition: transform var(--transition-normal);
}

.modal--open .modal__container {
    transform: scale(1);
}

.modal__container--sm {
    max-width: 400px;
}

.modal__container--md {
    max-width: 500px;
}

.modal__container--lg {
    max-width: 700px;
}

.modal__container--xl {
    max-width: 900px;
}

.modal__content {
    display: flex;
    flex-direction: column;
    max-height: 90vh;
}

.modal__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: var(--spacing-6);
    border-bottom: 1px solid var(--color-gray-200);
    flex-shrink: 0;
}

.modal__title {
    font-size: var(--font-size-lg);
    font-weight: var(--font-weight-semibold);
    margin: 0;
    color: var(--color-gray-900);
}

.modal__close {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    background: none;
    border: none;
    border-radius: var(--radius-md);
    color: var(--color-gray-500);
    cursor: pointer;
    transition: all var(--transition-fast);
}

.modal__close:hover {
    background-color: var(--color-gray-100);
    color: var(--color-gray-700);
}

.modal__close-icon {
    width: 20px;
    height: 20px;
    stroke-width: 2;
}

.modal__body {
    padding: var(--spacing-6);
    overflow-y: auto;
    flex: 1;
}

.modal__footer {
    padding: var(--spacing-6);
    border-top: 1px solid var(--color-gray-200);
    background-color: var(--color-gray-50);
    flex-shrink: 0;
}

/* Responsive */
@media (max-width: 640px) {
    .modal {
        padding: var(--spacing-2);
    }
    
    .modal__container {
        max-width: 100%;
        max-height: 95vh;
    }
    
    .modal__header,
    .modal__body,
    .modal__footer {
        padding: var(--spacing-4);
    }
}
</style>

<script>
// Modal JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('<?php echo $modal_id; ?>');
    if (!modal) return;
    
    const openButtons = document.querySelectorAll(`[data-modal-open="<?php echo $modal_id; ?>"]`);
    const closeButtons = modal.querySelectorAll('[data-modal-close]');
    
    // Open modal
    openButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            openModal(modal);
        });
    });
    
    // Close modal
    closeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            closeModal(modal);
        });
    });
    
    // Close on backdrop click
    modal.addEventListener('click', function(e) {
        if (e.target === modal || e.target.classList.contains('modal__backdrop')) {
            closeModal(modal);
        }
    });
    
    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('modal--open')) {
            closeModal(modal);
        }
    });
});

function openModal(modal) {
    modal.classList.add('modal--open');
    document.body.style.overflow = 'hidden';
    
    // Focus first input in modal
    const firstInput = modal.querySelector('input, textarea, select, button');
    if (firstInput) {
        setTimeout(() => firstInput.focus(), 100);
    }
}

function closeModal(modal) {
    modal.classList.remove('modal--open');
    document.body.style.overflow = '';
}
</script>
