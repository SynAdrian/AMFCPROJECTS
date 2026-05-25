@extends('format.layout')

@section('title', 'Profile - AMFC')

@section('content')
    <h1>Client Profile</h1>
    <p>Manage your personal information and account preferences.</p>
    
    <div class="content-section">
        <h2>Profile Information</h2>
        <div class="stats-grid">
            <div class="card">
            @php
                $clients = $clients ?? [];
                $grade = $grade ?? null;
                $averageGrade = count($clients) ? round(collect($clients)->avg('grade'), 1) : null;
                $passedCount = count($clients) ? collect($clients)->where('grade', '>=', 75)->count() : 0;
            @endphp

            <section class="entity-shell">
                <header class="entity-header">
                    <div>
                        <p class="entity-kicker">Profile</p>
                        <h2>Client Profile</h2>
                        <p class="entity-subtitle">A clearer summary of the sample records and grade status.</p>
                    </div>
                    <div class="entity-actions">
                        <a href="{{ route('client.index') }}" class="button-secondary">Sample List</a>
                        <a href="{{ route('aboutUsRoute') }}" class="button-primary">About Us</a>
                    </div>
                </header>

                <div class="entity-body">
                    <div class="stats-grid">
                        <div class="card">
                            <h3>Total Records</h3>
                            <p>{{ count($clients) }} client{{ count($clients) === 1 ? '' : 's' }}</p>
                        </div>
                        <div class="card">
                            <h3>Passing</h3>
                            <p>{{ $passedCount }} client{{ $passedCount === 1 ? '' : 's' }} at 75 or above</p>
                        </div>
                        <div class="card">
                            <h3>Average Grade</h3>
                            <p>{{ $averageGrade !== null ? $averageGrade . '%' : 'No grade data yet' }}</p>
                        </div>
                    </div>

                    <div class="content-section" style="margin-top: 1.25rem;">
                        <h2>Profile Information</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Address</th>
                                    <th>Grade</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($clients as $client)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $client['name'] }}</td>
                                        <td>{{ $client['course'] }}</td>
                                        <td>{{ $client['address'] }}</td>
                                        <td>{{ $client['grade'] }}</td>
                                        <td>
                                            @if ($client['grade'] >= 75)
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
                            </tbody>
                        </table>
                    </div>

                    <div class="stats-grid" style="margin-top: 1.25rem;">
                        <div class="card">
                            <h3>Grade Summary</h3>
                            <p>
                                @if ($grade === null)
                                    No grade provided.
                                @elseif ($grade >= 90)
                                    Excellent
                                @elseif ($grade >= 80)
                                    Very Good
                                @elseif ($grade >= 70)
                                    Needs Improvement
                                @else
                                    Failed
                                @endif
                            </p>
                        </div>
                        <div class="card">
                            <h3>Current Grade</h3>
                            <p>{{ $grade !== null ? $grade . '%' : 'Not set' }}</p>
                        </div>
                        <div class="card">
                            <h3>Next Step</h3>
                            <p>Use the dashboard and about pages to navigate the rest of the site.</p>
                        </div>
                    </div>
                </div>
            </section>