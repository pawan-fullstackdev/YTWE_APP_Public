@extends('emails.universal-template', [
    'subject' => $type . ' Backup Successful - ' . config('app.name'),
    'actionUrl' => $downloadUrl,
    'actionText' => 'Download ' . $type . ' Archive',
    'note' => 'This is an automated backup. Please keep this file secure. The download link is protected and meant only for authorized administrators.',
])

@section('content')
<p>Hello Admin,</p>

<p>Your automated <strong>{{ $type }}</strong> backup has been completed successfully. Here are the details of the archive:</p>

<div style="background-color: #f7fafc; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #e2e8f0;">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #edf2f7; color: #718096; width: 40%;"><strong>Backup Type:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #edf2f7; color: #2d3748;">{{ $type }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #edf2f7; color: #718096;"><strong>Filename:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #edf2f7; color: #2d3748; word-break: break-all;">{{ $filename }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; border-bottom: 1px solid #edf2f7; color: #718096;"><strong>File Size:</strong></td>
            <td style="padding: 8px 0; border-bottom: 1px solid #edf2f7; color: #2d3748;">{{ $size }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: #718096;"><strong>Generated At:</strong></td>
            <td style="padding: 8px 0; color: #2d3748;">{{ $date }}</td>
        </tr>
    </table>
</div>

<p>You can download the archive securely by clicking the button below.</p>
@endsection

