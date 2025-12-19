<table style="width: 100%; height: 100%; min-width: 348px; border-collapse: collapse;">
    <tbody>
    <tr style="text-align: center;">
        <td style="width: 32px;"></td>
        <td>
            <table style="max-width: 800px; border-collapse: collapse;">
                <tbody>
                <tr>
                    <td>
                        <table style="width: 100%; background-color: #D94235; min-width: 332px; max-width: 800px; border: 1px solid #e0e0e0; border-bottom: none; border-radius: 3px 3px 0 0;">
                            <tbody>
                            <tr><td style="height: 5px;" colspan="3"></td></tr>
                            <tr>
                                <td style="width: 32px; height: 32px;"></td>
                                <td style="font-family: 'Roboto', Helvetica, Arial, sans-serif; font-size: 18px; color: #ffffff;">{{$red_email_title}}</td>
                                <td style="width: 32px; height: 32px;"></td>
                                <td>
                                    <img src="{!! env('EMAIL_BANNER','https://strathmore.edu/wp-content/themes/strathmore/images/logo.png') !!}" style="max-width: 50%; height: auto;" alt=" " />
                                </td>
                            </tr>
                            <tr><td style="height: 5px;" colspan="3"></td></tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table style="width: 100%; background-color: #FAFAFA; min-width: 332px; max-width: 800px; border: 1px solid #f0f0f0; border-bottom: 1px solid #c0c0c0; border-radius: 0 0 3px 3px; border-top: none;">
                            <tbody>
                            <tr style="height: 16px;">
                                <td style="width: 32px;" rowspan="3"></td>
                                <td></td>
                                <td style="width: 32px;" rowspan="3"></td>
                            </tr>
                            <tr>
                                <td>
                                    <table style="min-width: 300px; border-collapse: collapse;">
                                        <tbody>
                                        <tr>
                                            <td style="font-family: 'Roboto', Helvetica, Arial, sans-serif; font-size: 14px; color: #202020; line-height: 1.5;">
                                                {!! $email_content !!}
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr style="height: 32px;"></tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr style="height: 16px;"></tr>
                <tr>
                    <td style="max-width: 800px; font-family: 'Roboto', Helvetica, Arial, sans-serif; font-size: 10px; color: #bcbcbc; line-height: 1.5;"></td>
                </tr>
                <tr>
                    <td>
                        <table style="font-family: 'Roboto', Helvetica, Arial, sans-serif; font-size: 10px; color: #666666; line-height: 18px; padding-bottom: 10px; border-collapse: collapse;">
                            <tbody>
                            <tr>
                                <td>You received this mandatory email service announcement to update you about important changes to your account.</td>
                            </tr>
                            <tr>
                                <td>
                                    <div style="direction: ltr; text-align: left;">
                                        <a href="http://www.strathmore.edu" target="_blank" style="text-decoration: none; color: #666666; cursor: pointer;">&copy; {{ date('Y') }} PHONEBILL - Strathmore University ICT Services</a>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
        <td style="width: 32px;"></td>
    </tr>
    <tr style="height: 32px;"></tr>
    </tbody>
</table>
