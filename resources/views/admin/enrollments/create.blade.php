@extends('format.layout')

@section('content')
<style>
    .enrollment-shell {
        display: grid;
        gap: 1.25rem;
    }

    .enrollment-panel {
        border: 1px solid #dbe4ee;
        border-radius: 12px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        box-shadow: 0 14px 28px rgba(36, 61, 86, 0.08);
        padding: 1.25rem;
    }

    .enrollment-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .enrollment-subtitle {
        color: #5c738b;
        margin-top: 0.35rem;
    }

    .course-search {
        max-width: 320px;
        width: 100%;
    }

    .course-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 0.9rem;
        margin-top: 0.85rem;
    }

    .course-option {
        display: block;
        border: 1px solid #d7e3ef;
        border-radius: 12px;
        padding: 0.85rem 0.95rem;
        background: #fff;
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        min-height: 100%;
    }

    .course-option:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 18px rgba(23, 57, 88, 0.08);
        border-color: #9fb9d2;
    }

    .course-option input {
        margin-right: 0.6rem;
        transform: translateY(1px);
    }

    .course-code {
        display: inline-block;
        margin-bottom: 0.25rem;
        padding: 0.18rem 0.5rem;
        border-radius: 999px;
        background: #e7f0fa;
        color: #264566;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .course-name {
        color: #24405b;
        font-weight: 600;
        line-height: 1.35;
    }

    .course-meta {
        color: #64788d;
        font-size: 0.85rem;
        margin-top: 0.3rem;
    }

    .selected-count {
        color: #4b6278;
        font-size: 0.9rem;
    }

    .empty-state {
        padding: 1rem;
        border: 1px dashed #c8d7e4;
        border-radius: 10px;
        background: #f8fbff;
        color: #607386;
    }
</style>

<section class="entity-shell enrollment-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Administration</p>
            <h2>Enroll Student in Courses</h2>
            <p class="entity-subtitle">Choose one student, then select one or many subjects/courses to enroll.</p>
        </div>
        <div class="entity-actions">
            <a href="{{ route('admin.enrollments.index') }}" class="button-secondary">Back to Enrollments</a>
        </div>
    </header>

    @if ($errors->any())
        <div class="flash-success" style="background:#fff1f1;color:#8b1e2a;border-left-color:#d54a4a;">
            <strong>Please fix the following:</strong>
            <ul style="margin:0.5rem 0 0 1.15rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.enrollments.store') }}" class="student-form enrollment-shell" id="enrollment-form">
        @csrf

        <div class="form-grid">
            <div class="enrollment-panel">
                <div class="form-field form-field-full">
                    <label for="student_id">Student</label>
                    <select name="student_id" id="student_id" required>
                        <option value="">-- Select student --</option>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
                                {{ $student->fname }} {{ $student->lname }}
                                @if(optional($student->degree)->name)
                                    - {{ $student->degree->name }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="enrollment-subtitle">Pick the student you want to enroll.</small>
                </div>
            </div>

            <div class="enrollment-panel">
                <div class="enrollment-toolbar">
                    <div>
                        <h3 style="margin-bottom:0.25rem;">Subject / Course</h3>
                        <p class="enrollment-subtitle">Select one or many subjects using the cards below.</p>
                    </div>
                    <div class="course-search form-field" style="margin:0;">
                        <label for="course-filter">Search subjects</label>
                        <input type="search" id="course-filter" placeholder="Type a course code or name">
                    </div>
                </div>

                @if ($courses->isEmpty())
                    <div class="empty-state">No courses found.</div>
                @else
                    <div class="selected-count" id="selected-count">0 subject(s) selected</div>
                    <div class="course-grid" id="course-grid">
                        @foreach ($courses as $course)
                            <label class="course-option" data-course-text="{{ strtolower($course->code.' '.$course->name.' '.$course->description) }}">
                                <input
                                    type="checkbox"
                                    name="courses[]"
                                    value="{{ $course->id }}"
                                    class="course-check"
                                    @checked(in_array($course->id, old('courses', [])))
                                >
                                <span class="course-code">{{ $course->code }}</span>
                                <div class="course-name">{{ $course->name }}</div>
                                @if($course->description)
                                    <div class="course-meta">{{ $course->description }}</div>
                                @endif
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="form-actions">
            <button class="button-primary" type="submit">Enroll Student</button>
            <a href="{{ route('admin.enrollments.index') }}" class="button-secondary">Cancel</a>
        </div>
    </form>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterInput = document.getElementById('course-filter');
        const courseCards = Array.from(document.querySelectorAll('.course-option'));
        const courseChecks = Array.from(document.querySelectorAll('.course-check'));
        const selectedCount = document.getElementById('selected-count');

        function updateSelectedCount() {
            const count = courseChecks.filter((checkbox) => checkbox.checked).length;
            if (selectedCount) {
                selectedCount.textContent = `${count} subject(s) selected`;
            }
        }

        function applyFilter() {
            const query = (filterInput?.value || '').trim().toLowerCase();

            courseCards.forEach((card) => {
                const text = card.dataset.courseText || '';
                card.style.display = text.includes(query) ? '' : 'none';
            });
        }

        filterInput?.addEventListener('input', applyFilter);
        courseChecks.forEach((checkbox) => checkbox.addEventListener('change', updateSelectedCount));
        updateSelectedCount();
        applyFilter();
    });
</script>
@endsection
