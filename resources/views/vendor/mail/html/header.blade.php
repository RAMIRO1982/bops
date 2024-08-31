@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: flex; justify-content: center; align-items: center; column-gap: 0.25rem;">
            <div style="display: flex; align-items: center; column-gap: 0;">
                <img src="{{ asset('logo_full.png') }}" alt="logo" style="width: 140px;"/>
                <span style="font-size: 3rem; line-height: 1; font-weight: 700">
                    <span style="font-size: 1.125rem; line-height: 1.75rem; color:#6B7280">.com.co</span>
                </span>
            </div>
        </a>
    </td>
</tr>
