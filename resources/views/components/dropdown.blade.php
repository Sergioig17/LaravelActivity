@props(['align' => 'right', 'width' => '48', 'contentClasses' => ''])

<div>
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open" style="display: none;">
        <div>
            {{ $content }}
        </div>
    </div>
</div>
