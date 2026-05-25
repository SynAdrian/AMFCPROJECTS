<section class="page-heading student-detail-heading">
    <p class="eyebrow">Student Profile</p>
    <h1>Student Details</h1>
    <p>Complete information for this student, including contact information and degree assignment.</p>
</section>

<section class="student-detail-shell">
    <div class="student-detail-banner">
        <div class="student-detail-avatar" aria-hidden="true">
            {{ strtoupper(substr((string) $student->fname, 0, 1)) }}{{ strtoupper(substr((string) $student->lname, 0, 1)) }}
        </div>
        <div class="student-detail-title-wrap">
            <h2>{{ $student->fname }} {{ $student->mname ?? '' }} {{ $student->lname }}</h2>
            <p class="student-degree-pill">{{ $student->degree?->name ?? 'No Degree Assigned' }}</p>
        </div>
    </div>

    <div class="student-detail-grid">
        <article class="student-detail-card">
            <h3>Personal Information</h3>
            <dl>
                <div class="detail-row">
                    <dt>First Name</dt>
                    <dd>{{ $student->fname ?: 'N/A' }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Middle Name</dt>
                    <dd>{{ $student->mname ?: 'N/A' }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Last Name</dt>
                    <dd>{{ $student->lname ?: 'N/A' }}</dd>
                </div>
            </dl>
        </article>

        <article class="student-detail-card">
            <h3>Contact Information</h3>
            <dl>
                <div class="detail-row">
                    <dt>Contact Number</dt>
                    <dd>{{ $student->contact_number }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Email</dt>
                    <dd>{{ $student->email }}</dd>
                </div>
                <div class="detail-row">
                    <dt>Degree</dt>
                    <dd>{{ $student->degree?->name ?? 'N/A' }}</dd>
                </div>
            </dl>
        </article>

        <article class="student-detail-card student-detail-card-wide">
            <h3>Description</h3>
            <p>{{ $student->description ?: 'No description provided.' }}</p>
        </article>
    </div>

    <div class="form-actions student-detail-actions">
        <a href="{{ route('students.edit', $student->id) }}" class="button-primary js-student-edit">Edit Student</a>
        <a href="{{ route('students.index') }}" class="button-secondary ajax-modal-close">Back to Student List</a>
    </div>
</section>
