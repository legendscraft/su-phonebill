<table class="panel" style="width: 100%; border-collapse: collapse;">
    <tr>
        <td class="panel-content" style="padding: 16px; background-color: #f1f1f1;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td class="panel-item" style="padding: 16px; background-color: #ffffff; border: 1px solid #ddd;">
                        {{ Illuminate\Mail\Markdown::parse($slot) }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
