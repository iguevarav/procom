@props(['title' => 'Todavía no hay registros', 'description' => 'Los registros aparecerán aquí cuando los agregues.', 'icon' => 'box'])
<div class="empty py-5"><div class="empty-icon"><x-icon :name="$icon" width="38" height="38" /></div><p class="empty-title">{{ $title }}</p><p class="empty-subtitle text-secondary">{{ $description }}</p>{{ $slot }}</div>
