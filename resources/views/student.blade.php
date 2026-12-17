<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ប្រព័ន្ធគ្រប់គ្រងព័ត៌មាននិស្សិត</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .avatar-circle{
            width:40px;height:40px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-weight:700;color:#fff
        }
        .card-hero{border-radius:12px}
        .table-actions .btn{padding:.32rem .5rem}
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
<nav class="navbar navbar-expand-lg navbar-light bg-white rounded-3 shadow-sm mb-4 py-3">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold text-primary fs-4 letter-spacing-1" href="#">
            SOAVERDY <span class="text-danger">SOR</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-2">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold px-3 text-secondary" aria-current="page" href="#">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold px-3 text-secondary" href="#" id="studentsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Students
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm p-2 rounded-3" aria-labelledby="studentsDropdown">
                        <li><a class="dropdown-item rounded-2" href="#">All Students</a></li>
                        <li><a class="dropdown-item rounded-2" href="#">Attendance</a></li>
                        <li><a class="dropdown-item rounded-2" href="#">Grades & Exam Results</a></li>
                        <li><hr class="dropdown-divider my-2"></li>
                        <li><a class="dropdown-item rounded-2 text-primary fw-medium" href="#">+ Add New Student</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold px-3 text-secondary" href="#" id="coursesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Courses
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm p-2 rounded-3" aria-labelledby="coursesDropdown">
                        <li><a class="dropdown-item rounded-2" href="#">Classrooms</a></li>
                        <li><a class="dropdown-item rounded-2" href="#">Schedules</a></li>
                        <li><a class="dropdown-item rounded-2" href="#">Subjects</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold px-3 text-secondary" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Reports
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm p-2 rounded-3" aria-labelledby="reportsDropdown">
                        <li><a class="dropdown-item rounded-2" href="#">Financial Reports</a></li>
                        <li><a class="dropdown-item rounded-2" href="#">Student Analytics</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-secondary" href="#">Settings</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <div class="d-flex align-items-center me-2">
                    <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <span class="fw-bold small">A</span>
                    </div>
                    <span class="text-dark fw-medium small">Admin</span>
                </div>
                <button class="btn btn-primary btn-sm px-4 py-2 rounded-pill shadow-sm fw-medium">+ Add Student</button>
            </div>
        </div>
    </div>
</nav>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row text-dark">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header {{ $studentEdit ? 'bg-warning text-dark' : 'bg-primary text-white' }}">
                    <h5 class="mb-0 fw-bold">{{ $studentEdit ? 'changes history stydent' : 'New History' }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('students.storeOrUpdate') }}" method="POST">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $studentEdit ? $studentEdit->id : '' }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $studentEdit ? $studentEdit->name : '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Sex</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sex" value="Male" {{ ($studentEdit && $studentEdit->sex == 'ប្រុស') ? 'checked' : '' }} required>
                                <label class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sex" value="Fele" {{ ($studentEdit && $studentEdit->sex == 'ស្រី') ? 'checked' : '' }} required>
                                <label class="form-check-label">Fele</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Place of Birth</label>
                            <input type="text" name="place_of_birth" class="form-control" value="{{ $studentEdit ? $studentEdit->place_of_birth : '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Age</label>
                            <input type="number" name="age" class="form-control" value="{{ $studentEdit ? $studentEdit->age : '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">expertise</label><br>
                            @php
                                $selectedLanguages = $studentEdit && is_array($studentEdit->language) ? $studentEdit->language : [];
                            @endphp
                            @foreach(['IT', 'Makating', 'English', 'Acounting'] as $lang)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="language[]" value="{{ $lang }}" {{ in_array($lang, $selectedLanguages) ? 'checked' : '' }}>
                                    <label class="form-check-label">{{ $lang }}</label>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn {{ $studentEdit ? 'btn-warning text-dark' : 'btn-success' }} w-100 fw-bold">
                            {{ $studentEdit ? 'Update' : 'Save' }}
                        </button>
                        
                        @if($studentEdit)
                            <a href="{{ route('students.index') }}" class="btn btn-secondary w-100 mt-2">Concel</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0 fw-bold">Student All</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Sex</th>
                                    <th></th>
                                    <th>Age</th>
                                    <th>Expertise</th>
                                    <th class="text-center">E&D</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $key => $student)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td class="fw-bold">{{ $student->name }}</td>
                                        <td>{{ $student->sex }}</td>
                                        <td>{{ $student->place_of_birth }}</td>
                                        <td>{{ $student->age }}</td>
                                        <td>
                                            {{ $student->language ? implode(', ', $student->language) : 'N/A' }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('students.index', ['edit_id' => $student->id]) }}" class="btn btn-sm btn-info text-white me-1">Edite</a>
                                            
                                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Your Delete?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">No Storage Student</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>