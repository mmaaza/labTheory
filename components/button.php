<?php
/**
 * Button Component
 * 
 * Usage:
 * <?php 
 * $button_text = 'Click Me';
 * $button_type = 'primary';
 * $button_size = 'md';
 * $button_href = '#';
 * include 'components/button.php'; 
 * ?>
 */

$button_text = $button_text ?? 'Button';
$button_type = $button_type ?? 'primary'; // primary, secondary, outline, ghost
$button_size = $button_size ?? 'md'; // sm, md, lg
$button_href = $button_href ?? null;
$button_onclick = $button_onclick ?? null;
$button_disabled = $button_disabled ?? false;
$button_loading = $button_loading ?? false;
$button_icon = $button_icon ?? null;
$button_class = $button_class ?? '';
$button_attributes = $button_attributes ?? '';

// Build button classes
$classes = ['btn', "btn--{$button_type}", "btn--{$button_size}"];
if ($button_class) {
    $classes[] = $button_class;
}
if ($button_disabled) {
    $classes[] = 'btn--disabled';
}
if ($button_loading) {
    $classes[] = 'btn--loading';
}

$class_string = implode(' ', $classes);

// Build attributes
$attributes = [];
if ($button_disabled) {
    $attributes[] = 'disabled';
}
if ($button_onclick) {
    $attributes[] = "onclick=\"{$button_onclick}\"";
}
if ($button_attributes) {
    $attributes[] = $button_attributes;
}

$attributes_string = implode(' ', $attributes);

// Determine if it's a link or button
$is_link = !empty($button_href);
$tag = $is_link ? 'a' : 'button';
$href_attr = $is_link ? "href=\"{$button_href}\"" : '';
?>

<<?php echo $tag; ?> 
    <?php echo $href_attr; ?>
    class="<?php echo $class_string; ?>"
    <?php echo $attributes_string; ?>
>
    <?php if ($button_icon): ?>
        <span class="btn__icon">
            <?php echo $button_icon; ?>
        </span>
    <?php endif; ?>
    
    <span class="btn__text">
        <?php echo $button_text; ?>
    </span>
    
    <?php if ($button_loading): ?>
        <span class="btn__loading">
            <svg class="btn__spinner" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" stroke-dasharray="60" stroke-dashoffset="60">
                    <animate attributeName="stroke-dashoffset" dur="1s" values="60;0" repeatCount="indefinite"/>
                </circle>
            </svg>
        </span>
    <?php endif; ?>
</<?php echo $tag; ?>>

<style>
/* Button Loading State */
.btn--loading {
    position: relative;
    pointer-events: none;
}

.btn--loading .btn__text {
    opacity: 0;
}

.btn--loading .btn__loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn__spinner {
    width: 16px;
    height: 16px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Button Icon */
.btn__icon {
    display: inline-flex;
    align-items: center;
    margin-right: var(--spacing-2);
}

.btn__icon svg {
    width: 16px;
    height: 16px;
}

/* Button States */
.btn--disabled {
    opacity: 0.6;
    cursor: not-allowed;
    pointer-events: none;
}

/* Button Variants */
.btn--danger {
    background-color: var(--color-error);
    color: var(--color-white);
    border-color: var(--color-error);
}

.btn--danger:hover {
    background-color: #dc2626;
    border-color: #dc2626;
}

.btn--success {
    background-color: var(--color-success);
    color: var(--color-white);
    border-color: var(--color-success);
}

.btn--success:hover {
    background-color: #059669;
    border-color: #059669;
}

.btn--warning {
    background-color: var(--color-warning);
    color: var(--color-white);
    border-color: var(--color-warning);
}

.btn--warning:hover {
    background-color: #d97706;
    border-color: #d97706;
}

/* Button Sizes */
.btn--xs {
    padding: var(--spacing-1) var(--spacing-3);
    font-size: var(--font-size-xs);
    min-height: 28px;
}

.btn--xl {
    padding: var(--spacing-5) var(--spacing-10);
    font-size: var(--font-size-xl);
    min-height: 56px;
}

/* Full Width Button */
.btn--full {
    width: 100%;
    justify-content: center;
}
</style>
