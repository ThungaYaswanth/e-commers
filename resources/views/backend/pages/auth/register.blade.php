<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Page</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container">

        <div class="row justify-content-center align-items-center vh-100">

            <div class="col-md-5">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body p-5">

                        <h2 class="text-center mb-4">
                            Register
                        </h2>

                        <form method="post" action="{{ route ('admin.registerstore')}}">
                            @csrf

                            <div class="mb-3">

                                <label class="form-label">
                                    Name
                                </label>

                                <input type="text"
                                    class="form-control"
                                    name="name"
                                    placeholder="Enter Name"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input type="email"
                                    class="form-control"
                                    name="email"
                                    placeholder="Enter Email"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Password
                                </label>

                                <input type="password"
                                    class="form-control"
                                     name="password"
                                    placeholder="Create Password"
                                    required>

                            </div>


                            <button type="submit" class="btn btn-success w-100">
                                Register
                            </button>

                        </form>

                        <p class="text-center mt-3">

                            Already have an account ?

                            <a href="{{ route ('login') }}">
                                Login
                            </a>

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>