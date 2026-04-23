<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Sky Hotel</title>
        <link rel="icon" type="image/png" href="photo/icon.png">

    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                url('photo/sky3.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .booking-card {
            padding: 50px;
            border-radius: 20px;
            border: 3px solid #ffffff; 
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
            width: 100%;
            max-width: 550px;
            color: white;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .brand-name {
            font-family: 'Georgia', serif;
            font-size: 4rem;
            font-weight: bold;
            letter-spacing: 10px; 
            margin: 0 0 15px 0;
            text-transform: uppercase;
            color: #ffffff;
            text-shadow: 4px 4px 10px rgba(0,0,0,0.5);
        }

        h2 {
            font-weight: bold;
            font-size: 1.8rem;
            margin-bottom: 5px;
            letter-spacing: 1px;
            color: #ffffff;
        }

        p {
            font-weight:900;
            font-size: 0.95rem;
            margin-bottom: 35px;
            color: #ffffff;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .input-box {
            display: flex;
            flex-direction: column;
            flex: 1;
            text-align: left;
        }

        .input-box label {
            font-size: 1,5rem;
            font-weight:bold;
            margin-bottom: 8px;
            font-weight: bold;
            color: #b28a33a3;
        }

        .input-box input {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid transparent;
            background-color: rgba(0, 0, 0, 0.28);
            color: #333;
            font-size: 1rem;
            outline: none;
        }

        .input-box input:focus {
            border: 2px solid #ffffff;
        }

        .input-box input:invalid:focus {
            border: 2px solid #ff5252;
        }

        button {
            width: 100%;
            padding: 18px;
            background-color: #b26f0b3b;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        button:hover {
            background-color: #e66b06dc;
            transform: scale(1.02);
        }
        .logo{
            position: absolute;
            top: 30px;
            left: 20px;
            width: 120px;
        }
        
       
    </style>
</head>
<body>
    <header>

    <img src="photo/icon.png" alt="Sky Hotel Logo" class="logo" width="120">
    </header>

    <div class="booking-card">
    <h1 class="brand-name">SKY HOTEL</h1>
    
    <h2>Book Your Service</h2><br><br>
    
    <form>
      <div class="row">
        <div class="input-box">
          <label>Full Name</label>
          <input type="text" placeholder="John Doe" required>
        </div>

        <div class="input-box">
          <label>Email</label>
          <input type="email" placeholder="john@email.com" required>
        </div>
      </div>

      <div class="input-box full" style="margin-bottom: 30px;">
        <label>Numéro de téléphone</label>
        <input type="tel" name="telephone" id="tele" placeholder="06 12 34 56 78" required>
      </div>

      <button type="submit">Confirm Booking</button>
    </form>
</div>

</body>
</html>