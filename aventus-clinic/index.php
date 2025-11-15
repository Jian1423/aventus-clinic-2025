<?php
session_start();
include 'includes/config.php';

// Check if user is logged in
$loggedIn = isset($_SESSION['user_id']);
$userRole = $loggedIn ? $_SESSION['user_role'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aventus Clinic - Patient Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Aventus Clinic</h1>
            <p>Patient Appointment and Management System</p>
        </div>

        <?php if (!$loggedIn): ?>
            <!-- Authentication Tabs -->
            <div class="tabs">
                <div class="tab active" onclick="switchTab('loginTab')">Login</div>
                <div class="tab" onclick="switchTab('registerTab')">Register</div>
            </div>

            <!-- Login Tab -->
            <div id="loginTab" class="tab-content card">
                <h2>Login to Your Account</h2>
                <p>Access your appointments and medical records</p>
                
                <form action="pages/auth.php" method="POST" style="margin-top: 20px;">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <input type="email" id="loginEmail" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" name="password" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="loginRole">Login As</label>
                        <select id="loginRole" name="role" class="form-control" required>
                            <option value="patient">Patient</option>
                            <option value="doctor">Doctor</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>

            <!-- Registration Tab -->
            <div id="registerTab" class="tab-content card" style="display: none;">
                <h2>Register as New Patient</h2>
                <p>Create an account to book appointments and manage your health</p>
                
                <form action="pages/auth.php" method="POST" style="margin-top: 20px;" onsubmit="return validateRegistrationForm()">
                    <input type="hidden" name="action" value="register">
                    <input type="hidden" id="faceStatus" name="face_registered" value="0">
                    
                    <div class="grid grid-cols-2">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2">
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="idType">ID Type *</label>
                            <select id="idType" name="id_type" class="form-control" required>
                                <option value="National ID">National ID</option>
                                <option value="Student ID">Student ID</option>
                                <option value="Senior ID">Senior ID</option>
                                <option value="Passport">Passport</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="idNumber">ID Number *</label>
                        <div style="display: flex; gap: 10px;">
                            <input type="text" id="idNumber" name="id_number" class="form-control" required>
                            <button type="button" class="btn btn-outline" onclick="clearIdNumber()">Clear</button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Face Recognition</label>
                        <div class="face-recognition-box" id="faceRecognitionBox">
                            <div style="font-size: 48px; margin-bottom: 15px;">📷</div>
                            <p>Position your face in the frame</p>
                            <button type="button" id="registerFaceBtn" class="btn btn-primary" onclick="simulateFaceRecognition()">
                                Scan Face
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Register</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Dashboard for logged in users -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <div>
                        <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
                        <p>Role: <?php echo ucfirst($userRole); ?></p>
                    </div>
                    <a href="pages/auth.php?action=logout" class="btn btn-outline">Logout</a>
                </div>
                
                <?php if ($userRole === 'patient'): ?>
                    <!-- Patient Dashboard -->
                    <div class="tabs">
                        <div class="tab active" onclick="switchTab('dashboardTab')">Dashboard</div>
                        <div class="tab" onclick="switchTab('bookTab')">Book Appointment</div>
                    </div>
                    
                    <div id="dashboardTab" class="tab-content">
                        <h3>Your Information</h3>
                        <div class="grid grid-cols-3" style="margin: 20px 0;">
                            <div class="doctor-card">
                                <h4>Patient ID</h4>
                                <p><?php echo $_SESSION['user_id']; ?></p>
                            </div>
                            <div class="doctor-card">
                                <h4>Email</h4>
                                <p><?php echo $_SESSION['user_email']; ?></p>
                            </div>
                            <div class="doctor-card">
                                <h4>Phone</h4>
                                <p><?php echo $_SESSION['user_phone']; ?></p>
                            </div>
                        </div>
                        
                        <h3>Upcoming Appointments</h3>
                        <div style="margin-top: 20px; text-align: center; padding: 40px; border: 2px dashed #ccc; border-radius: 10px;">
                            <p>No upcoming appointments</p>
                            <button class="btn btn-primary" onclick="switchTab('bookTab')" style="margin-top: 15px;">Book Appointment</button>
                        </div>
                    </div>
                    
                    <div id="bookTab" class="tab-content" style="display: none;">
                        <h3>Book New Appointment</h3>
                        
                        <form action="pages/appointment.php" method="POST">
                            <input type="hidden" name="action" value="book">
                            <input type="hidden" id="selectedDate" name="date">
                            <input type="hidden" id="selectedTime" name="time">
                            
                            <div class="form-group">
                                <label>Select Doctor</label>
                                <div class="grid grid-cols-3">
                                    <?php
                                    $stmt = $pdo->query("SELECT * FROM doctors");
                                    while ($doctor = $stmt->fetch(PDO::FETCH_ASSOC)):
                                    ?>
                                    <div class="doctor-card" style="margin: 10px;">
                                        <input type="radio" name="doctor_id" value="<?php echo $doctor['id']; ?>" id="doc<?php echo $doctor['id']; ?>" required>
                                        <label for="doc<?php echo $doctor['id']; ?>">
                                            <h4><?php echo $doctor['name']; ?></h4>
                                            <p><?php echo $doctor['specialty']; ?></p>
                                        </label>
                                    </div>
                                    
                                    <?php endwhile; ?>
                                </div>
                            </div>
                            
                            <!--
                            <div class="form-group">
                                <label>Select Date</label>
                                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                                    <?php for ($i = 1; $i <= 5; $i++): 
                                        $date = date('Y-m-d', strtotime("+$i days"));
                                        $day = date('D', strtotime($date));
                                        $formattedDate = date('M j', strtotime($date));
                                    ?>
                                    <div class="date-option" data-date="<?php echo $date; ?>" onclick="selectDate(this)" style="padding: 15px; border: 1px solid #ccc; border-radius: 5px; cursor: pointer; text-align: center;">
                                        <div><?php echo $day; ?></div>
                                        <div><?php echo $formattedDate; ?></div>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Select Time</label>
                                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                                    <?php 
                                    $times = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'];
                                    foreach ($times as $time): ?>
                                    <div class="time-slot" data-time="<?php echo $time; ?>" onclick="selectTime(this)">
                                        <?php echo $time; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            -->

                            <div class="form-group">
                                <label for="notes">Notes (Optional)</label>
                                <textarea id="notes" name="notes" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <div class="appointment-summary" id="appointmentSummary" style="display: none;">
                                <h4>Appointment Summary</h4>
                                <p>Doctor: <span id="summaryDoctor"></span></p>
                                <p>Date: <span id="summaryDate"></span></p>
                                <p>Time: <span id="summaryTime"></span></p>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Confirm Appointment</button>
                        </form>
                    </div>
                <?php elseif ($userRole === 'doctor'): ?>
                    <!-- Doctor Dashboard -->
                    <h3>Doctor Dashboard</h3>
                    <p>Welcome to your doctor dashboard. Here you can manage your appointments.</p>
                    <div class="form-group">
                                <label>Select Date</label>
                                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                                    <?php for ($i = 1; $i <= 5; $i++): 
                                        $date = date('Y-m-d', strtotime("+$i days"));
                                        $day = date('D', strtotime($date));
                                        $formattedDate = date('M j', strtotime($date));
                                    ?>
                                    <div class="date-option" data-date="<?php echo $date; ?>" onclick="selectDate(this)" style="padding: 15px; border: 1px solid #ccc; border-radius: 5px; cursor: pointer; text-align: center;">
                                        <div><?php echo $day; ?></div>
                                        <div><?php echo $formattedDate; ?></div>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                    <div class="form-group">
                                <label>Select Time</label>
                                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                                    <?php 
                                    $times = ['09:00', '10:00', '11:00', '14:00', '15:00', '16:00'];
                                    foreach ($times as $time): ?>
                                    <div class="time-slot" data-time="<?php echo $time; ?>" onclick="selectTime(this)">
                                        <?php echo $time; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>        
                <?php elseif ($userRole === 'admin'): ?>
                    <!-- Admin Dashboard -->
                    <h3>Admin Dashboard</h3>
                    <p>Welcome to the admin panel. Here you can manage the entire system.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>© 2023 Aventus Clinic. All rights reserved.</p>
            <p>123 Medical Drive, Health City, HC 12345</p>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
