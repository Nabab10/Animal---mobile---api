@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            @if (trim($slot) === 'Laravel')
                <img src="{{ asset('storage/images/bovin.png') }}" class="logo" alt="Bovin" style="height:50px;">

            @else
                {!! $slot !!}
            @endif
        </a>
    </td>
</tr>