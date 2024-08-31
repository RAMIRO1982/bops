@props(['url'])
<tr>
    <td class="header" style="padding: 20px 0; text-align: center; background-color: transparent;">
        <a href="{{ $url }}" style="text-decoration: none; color: inherit;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
                <tr>
                    <td style="padding-right: 10px; vertical-align: middle;">
                        <img src="{{ asset('logo_full.png') }}" alt="logo" style="width: 140px; height: auto; display: block;" />
                    </td>
                </tr>
            </table>
        </a>
    </td>
</tr>
