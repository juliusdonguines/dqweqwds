<?php session_start();  if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {     header("Location: login.php");     exit(); } ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Resource</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .main-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(46, 125, 50, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #2e7d32 0%, #4caf50 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .header h2 {
            font-size: 28px;
            font-weight: 300;
            margin-bottom: 8px;
        }

        .header p {
            opacity: 0.9;
            font-size: 14px;
        }

        .form-container {
            padding: 40px 30px;
        }

        .form-grid {
            display: grid;
            gap: 25px;
        }

        .form-group {
            position: relative;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #2e7d32;
            font-weight: 500;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #2e7d32;
            background: white;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        .file-upload-area {
            border: 2px dashed #e0e0e0;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            background: #fafafa;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .file-upload-area:hover {
            border-color: #2e7d32;
            background: #f8f9fa;
        }

        .file-upload-area input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 15px;
            background: #2e7d32;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .upload-text {
            color: #2e7d32;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .upload-hint {
            color: #666;
            font-size: 13px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2e7d32 0%, #4caf50 100%);
            color: white;
            padding: 18px 40px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(46, 125, 50, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .price-input-wrapper {
            position: relative;
        }

        .currency-symbol {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #2e7d32;
            font-weight: 600;
            z-index: 1;
        }

        .price-input-wrapper input {
            padding-left: 35px;
        }

        @media (min-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .header {
                padding: 50px 40px;
            }
            
            .form-container {
                padding: 50px 40px;
            }
        }

        @media (max-width: 599px) {
            body {
                padding: 10px;
            }
            
            .main-container {
                border-radius: 15px;
            }
            
            .header {
                padding: 30px 20px;
            }
            
            .form-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <h2>Create New Resource</h2>
            <p>Add a new bookable resource to your inventory</p>
        </div>

        <div class="form-container">
            <form action="create_process.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="type">Resource Type</label>
                        <select name="type" id="type" required>
                            <option value="">Choose type</option>
                            <option value="Room">Room</option>
                            <option value="Cottage">Cottage</option>
                            <option value="Table">Table</option>
                            <option value="Family Room">Family Room</option>
                            <option value="Aircondition">Aircondition</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="name">Resource Name</label>
                        <input type="text" name="name" id="name" placeholder="e.g., Cottage A, Room 101" required>
                    </div>

                    <div class="form-group">
                        <label for="pax">Capacity (People)</label>
                        <input type="number" name="pax" id="pax" placeholder="Maximum guests" min="1" required>
                    </div>

                    <div class="form-group">
                        <label for="price">Price Rate</label>
                        <div class="price-input-wrapper">
                            <span class="currency-symbol">₱</span>
                            <input type="number" name="price" id="price" class="price-input" placeholder="0.00" min="0" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="images">Resource Images</label>
                        <div class="file-upload-area">
                            <div class="upload-icon">📷</div>
                            <div class="upload-text">Click to upload images</div>
                            <div class="upload-hint">Upload up to 5 photos (JPG, PNG, GIF)</div>
                            <input type="file" name="images[]" id="images" accept="image/*" multiple>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Create Resource</button>
            </form>
        </div>
    </div>
</body>
</html>