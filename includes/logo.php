<?php
function render_logo(string $variant = 'dark'): string
{
    $textColor = $variant === 'light' ? '#111111' : '#FAF7F2';
    $subColor = $variant === 'light' ? '#9A773E' : '#C9A66B';
    return '
    <span class="brand-logo" data-variant="' . $variant . '">
      <svg class="brand-mark" width="42" height="42" viewBox="0 0 64 64" fill="none" aria-hidden="true">
        <circle cx="32" cy="32" r="29" stroke="#C9A66B" stroke-width="2"/>
        <circle cx="32" cy="32" r="24" stroke="#C9A66B" stroke-opacity="0.35" stroke-width="1"/>
        <path d="M19 47L32 16L45 47" stroke="' . $textColor . '" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M23 36H41" stroke="#C9A66B" stroke-width="2.6" stroke-linecap="round"/>
        <circle cx="43" cy="36" r="2.5" stroke="#C9A66B" stroke-width="1.6"/>
      </svg>
      <span class="brand-wordmark">
        <span class="brand-title" style="color:' . $textColor . '">AURELIA SALON</span>
        <span class="brand-subtitle" style="color:' . $subColor . '">YOUR STYLE · YOUR CONFIDENCE</span>
      </span>
    </span>';
}
