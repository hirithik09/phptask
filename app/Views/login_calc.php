<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sample Login with Calculator</title>

    <!-- Bootstrap CSS for styling -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h1>Sample Log In with Calculator</h1>

    <?php if (isset($isLoggedIn) && $isLoggedIn === true): ?>
        <!-- Logged In View -->
        <h2 class="text-success">Welcome Home <?= esc($name) ?></h2>

        <form method="get" action="/login-calc" class="mb-4">
            <button type="submit" class="btn btn-danger">Log Out</button>
        </form>

        <hr />

        <!-- Calculator Form -->
        <form id="calculatorForm" autocomplete="off" class="mb-3">
            <div class="mb-3">
                <label for="num1" class="form-label">Number 1:</label>
                <input id="num1" name="num1" type="text" class="form-control" placeholder="Please enter the first number" />
            </div>

            <div class="mb-3">
                <label for="operator" class="form-label">Operator:</label>
                <input id="operator" name="operator" type="text" class="form-control" placeholder="Enter operator (+, -, *, /, %)" />
            </div>

            <div class="mb-3">
                <label for="num2" class="form-label">Number 2:</label>
                <input id="num2" name="num2" type="text" class="form-control" placeholder="Please enter the second number" />
            </div>

            <button type="submit" id="calculateBtn" class="btn btn-primary">Calculate =</button>
        </form>

        <div class="mb-3">
            <label for="result" class="form-label">Result:</label>
            <input id="result" type="text" readonly class="form-control" placeholder="Result will appear here" />
        </div>

        <p id="display" class="mt-3 fs-5"></p>

    <?php else: ?>
        <!-- Login Form View -->
        <?php if (isset($isLoggedIn) && $isLoggedIn === false): ?>
            <h2 class="text-danger">Invalid credentials</h2>
        <?php endif; ?>

        <form id="loginForm" method="post" action="/login-calc/verifylogin" class="mb-3">
            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input name="name" id="name" type="text" class="form-control" placeholder="Please enter your name"  />
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input name="email" id="email" type="email" class="form-control" placeholder="Please enter your email"  />
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input name="password" id="password" type="password" class="form-control" placeholder="Please enter your password" />
            </div>

            <button type="submit" class="btn btn-success">Submit</button>
        </form>
    <?php endif; ?>
</div>

<script>
$(document).ready(function () {

    // -------- Login Form Validation --------
    if ($("#loginForm").length) {
        $("#loginForm").validate({
            rules: {
                name: {
                    required: true,
                    minlength: 3
                },
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 4
                }
            },
            messages: {
                name: {
                    required: "Please enter your name",
                    minlength: "Your name must be at least 3 characters long"
                },
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address"
                },
                password: {
                    required: "Please enter your password",
                    minlength: "Password must be at least 4 characters"
                }
            },
            errorClass: 'is-invalid',
            validClass: 'is-valid',
            errorElement: "div",
            errorPlacement: function (error, element) {
                error.addClass("invalid-feedback");
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass("is-invalid").removeClass("is-valid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalis").addClass("is-valid");
            },
            submitHandler:function(form){
                form.submit();
            }
        });
    }

    // -------- Calculator Form Validation & Calculation --------
    if ($("#calculatorForm").length) {

        // Custom validator for operator input
        $.validator.addMethod("validOperator", function(value, element) {
            return this.optional(element) || /^[+\-*/%]$/.test(value);
        }, "Please enter a valid operator (+, -, *, /, %)");

        $("#calculatorForm").validate({
            rules: {
                num1: {
                    required: true,
                    number: true
                },
                operator: {
                    required: true,
                    validOperator: true
                },
                num2: {
                    required: true,
                    number: true
                }
            },
            messages: {
                num1: {
                    required: "Please enter the first number",
                    number: "Please enter a valid number"
                },
                operator: {
                    required: "Please enter an operator",
                    validOperator: "Operator must be one of +, -, *, /, %"
                },
                num2: {
                    required: "Please enter the second number",
                    number: "Please enter a valid number"
                }
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass("error").removeClass("valid");
            },
            unhighlight: function(element) {
                $(element).removeClass("error").addClass("valid");
            },
            submitHandler: function(form) {
                const n1 = parseFloat($("#num1").val());
                const n2 = parseFloat($("#num2").val());
                const operator = $("#operator").val();

                if (operator === '/' && n2 === 0) {
                    alert("Cannot divide by zero!");
                    return false; // Prevent submission
                }

                let result;
                switch (operator) {
                    case '+': result = n1 + n2; break;
                    case '-': result = n1 - n2; break;
                    case '*': result = n1 * n2; break;
                    case '/': result = n1 / n2; break;
                    case '%': result = n1 % n2; break;
                    default:
                        alert("Invalid operator!");
                        return false;
                }

                $("#result").val(result);
                $("#display").text(`${n1} ${operator} ${n2} = ${result}`);

                return false; // Prevent form submission and page reload
            }
        });
    }

});
</script>
</body>
</html>
