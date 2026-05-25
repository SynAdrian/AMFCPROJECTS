@extends('format.layout')

@section('title', 'Profile - AMFC')

@section('content')
    <h1>Client Profile</h1>
    <p>Manage your personal information and account preferences.</p>
    
    <div class="content-section">
        <h2>Profile Information</h2>
        <br>
        <table>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Course</th>
                <th>Address</th>
                <th>Grade</th>
                <th>Status</th>
            </tr>
            @forelse ($clients as $client)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $client['name'] }}</td>
                    <td>{{ $client['course'] }}</td>
                    <td>{{ $client['address'] }}</td>
                    <td>{{ $client['grade'] }}</td>
                    <td>
                        @if($client['grade'] >= 75)
                            Passed
                        @else
                            Failed
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No clients found.</td>
                </tr>
            @endforelse
        </table>
        <br>
       <br>
       {{-- Grade odd and even  using else if --}}
        {{ $grade }}
        @if ($grade >= 90)
            Excellent
        @elseif ($grade >= 80)
            Very Good
            @elseif ($grade <=70)
            Failed
            @endif
        <br>
        @php
            $i=1;
        @endphp
        @while ($i <= 10)
            {{ $i }} <br>
            @php
                $i++;
            @endphp
            <br>
            
        @endwhile
        
        @for ($i = 0; $i < 5; $i++)
            @for ($j = 0; $j <= $i; $j++)
                *
            @endfor
            <br>
        @endfor
        
        

        <div class="stats-grid">
            <div class="card">
                <h3>Personal Details</h3>
                <p>Update your name and contact info</p>
            </div>
            <div class="card">
                <h3>Account Security</h3>
                <p>Change password and security settings</p>
            </div>
            <div class="card">
                <h3>Preferences</h3>
                <p>Customize your account settings</p>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection