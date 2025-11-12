<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h3 class="text-center mb-4">Kirim Email</h3>
                <div class="card">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('post-email') }}" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="name">Nama</label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Nama">
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">Email Tujuan</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Email Tujuan">
                            </div>
                            <div class="form-group mb-3">
                                <label for="subject">Subjek</label>
                                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subjek">
                            </div>
                            <div class="form-group mb-3">
                                <label for="body">Body Deskripsi</label>
                                <textarea name="body" class="form-control" id="body" cols="30" rows="10"></textarea>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Kirim Email</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
