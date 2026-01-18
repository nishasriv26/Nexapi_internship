@extends('Admin.layouts.master')

@section('main-body')
<div class="content-body">
    <div class="container-fluid"  style="background-color:rgb(8, 8, 118); color: white;">
        <h4>Contact Submissions</h4>
        <table class="table" style="border: 2px solid #000; width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="border: 2px solid #fff;">Full Name</th>
                    <th style="border: 2px solid #fff;">Email</th>
                    <th style="border: 2px solid #fff;">Phone</th>
                    <th style="border: 2px solid #fff;">Inquiry</th>
                    <th style="border: 2px solid #fff;">Message</th>
                    <th style="border: 2px solid #fff;">Submitted At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr>
                    <td style="border: 2px solid #fff;">{{ $contact->full_name }}</td>
                    <td style="border: 2px solid #fff;">{{ $contact->email }}</td>
                    <td style="border: 2px solid #fff;">{{ $contact->phone }}</td>
                    <td style="border: 2px solid #fff;">{{ $contact->inquiry }}</td>
                    <td style="border: 2px solid #fff;">{{ $contact->message }}</td>
                    <td style="border: 2px solid #fff;">{{ $contact->created_at->format('d M Y, h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
