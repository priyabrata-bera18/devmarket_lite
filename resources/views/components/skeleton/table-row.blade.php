@props(['cols' => 5])
<tr aria-hidden="true">
    @for($i = 0; $i < (int) $cols; $i++)
        <td><div class="dm-skeleton-text" style="width: {{ $i === 0 ? '70%' : ($i === (int)$cols - 1 ? '45%' : '60%') }};"></div></td>
    @endfor
</tr>
