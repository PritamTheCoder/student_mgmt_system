<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            background-color: #f4f6f9; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .card { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
        }
        .avatar-small { 
            width: 45px; 
            height: 45px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 2px solid #fff; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
        }
        .avatar-large {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .navbar { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        }
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4 p-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?page=student&action=index">
            <i class="fas fa-graduation-cap"></i> EduManager
        </a>
        <div class="d-flex">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="text-white me-3 align-self-center">
                    Hello, <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>
                </span>
                <a href="index.php?page=auth&action=logout" class="btn btn-sm btn-light text-primary fw-bold">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container">