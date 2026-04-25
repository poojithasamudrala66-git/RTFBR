<?php
session_start();

$dept = $_GET['dept'] ?? '';

$facultyData = [
    "cse" => [
        [
            "name" => "Dr. A. Vani Vathsala(HOD)",
            "phone" => "9876543210",
            "cabin" => "CM Block - Room 101",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-465766435.jpg"
        ],
        [
            "name" => "Dr. D. Durga Bhavani ",
            "phone" => "9876543211",
            "cabin" => "CSE Block - Room 102",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-3574852233.jpg"
        ],
        [
            "name" => "	Dr. V. Dattatreya ",
            "phone" => "9876543211",
            "cabin" => "CSE Block - Room 102",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-465766427.jpg"
        ],
        [
            "name" => "	Dr. G. Balakrishna ",
            "phone" => "9876543211",
            "cabin" => "CSE Block - Room 102",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-3572268181.jpg"
        ],

        
    ],

    "ds" => [
        [
            "name" => "Dr. S.V.Suryanarayana(HOD)",
            "phone" => "987563872",
            "cabin" => "CM Block - Room 201",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-3572025193.jpg"
        ],
        [
            "name" => "Dr. Annapurna Gummadi",
            "phone" => "9912205205",
            "cabin" => "CM Block - Room 201",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-3360124514.jpg"
        ],
        [
            "name" => "Mr. V.Praveen Kumar",
            "phone" => "9492868095",
            "cabin" => "CM Block - Room 201",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-7519599442.jpg"
        ],
        [
            "name" => "Mrs. E.Nitya",
            "phone" => "9492868095",
            "cabin" => "CM Block - Room 201",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-9638848161.jpg"
        ],
        [
            "name" => "Mrs. M. Nikita",
            "phone" => "6281539481",
            "cabin" => "CM Block - Room 201",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-7468491265.jpg"
        ],

        
    ],

    "aiml" => [
        [
            "name" => "Dr. Y. Sowmya Reddy",
            "phone" => "9876543213",
            "cabin" => "AIML Lab - Room 301",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-3538153491.jpg"
        ],
        [
            "name" => "	Dr. M. Surya Bhupal Rao",
            "phone" => "9876543213",
            "cabin" => "AIML Lab - Room 301",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-452890431.jpg"
        ],
        [
            "name" => "Dr. Y. Alekya Rani",
            "phone" => "9876543213",
            "cabin" => "AIML Lab - Room 301",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-10711256962.jpg"
        ],
        [
            "name" => "Dr. T. Venkata Ramana",
            "phone" => "9876543213",
            "cabin" => "AIML Lab - Room 301",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-9563453928.jpg"
        ],
        
    ],
    "eie" =>[
        [
            "name" => "Dr. S. Harivardhagini(HOD)",
            "phone" => "9985147962",
            "cabin" => "PG Block - Room 405",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-465766781.jpg" 
        ],
        [
            "name" => "Mr. B. Satish",
            "phone" => "9701188826",
            "cabin" => "PG Block - Room 403",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-465766753.jpg" 
        ],
        [
            "name" => "Dr. K. Uday",
            "phone" => "9885240614",
            "cabin" => "PG Block - Room 416",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-3186036620.jpg" 
        ],
        [
            "name" => "Dr. D. Shyam Prasad",
            "phone" => "7429262424",
            "cabin" => "PG Block - Room 421",
            "photo" => "https://cvr.ac.in/p/fp5520763/1-3572289128.jpg" 
        ],
    ],
        "eee" =>[
            [
                "name" => "Dr. G. Sree Lakshmi(HOD)",
                "phone" => "8897893714",
                "cabin" => "PG Block - Room 204",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-465766563.jpg"
            ],
            [
                "name" => "	Dr. Ch. Lokeshwara Reddy",
                "phone" => "9701114325",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-2181686605.jpg"
            ],
            [
                "name" => "	Mr. G. Manohar",
                "phone" => "9440486972",
                "cabin" => "PG Block - Room 223",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-465766517.jpg"
            ],
            [
                "name" => "	Mr. P. Vinodh Kumar",
                "phone" => "9866940740",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-747958515.jpg"
            ],
            
        ],
        "mech" =>[
            [
                "name" => "	Dr. M. Venkata Ramana(HOD)",
                "phone" => "9948084192",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-3197146855.jpg"
            ],
            [
                "name" => "Mr. P. Lava Kumar",
                "phone" => "8143913942",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-1430875240.jpg"
            ],
            [
                "name" => "	Mr. V. Rajender Kumar",
                "phone" => "9848437147",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-2185935777.jpg"
            ],
            [
                "name" => "	Dr. G. Mrudula",
                "phone" => "9848725602",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-1430875021.jpg"
            ],
            

        ],
        "ece" =>[
            [
                "name" => "	Dr. K. Yedukondalu(Assosciate Dean)",
                "phone" => "9849859932",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-465766601.jpg"
            ],
            [
                "name" => "Dr. L. Manjunath",
                "phone" => "9885794842",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-1424497573.jpg"
            ],
            [
                "name" => "Ms. P. Kavitha",
                "phone" => "9440938699",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-465766719.jpg"
            ],
            [
                "name" => "Ms. A. Anitha",
                "phone" => "9866615423",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-465766677.jpg"
            ],
            
            ],
          "cs" =>[
            [
                 
                "name" => "Dr. M. Radha",
                "phone" => "9866615423",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-9439791744.jpg"
            ],
            [
                "name" => "Dr. C. Raghavendra",
                "phone" => "9866615423",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-3553642702.jpg"
            ],
            [
                "name" => "	Mrs. M.Vasavi",
                "phone" => "9866615423",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-3194452956.jpg"
            ],
            [
                "name" => "Mr. G.Sravan Kumar",
                "phone" => "9866615423",
                "cabin" => "PG Block - Room 217",
                "photo" => "https://cvr.ac.in/p/fp5520763/1-7468733129.jpg"
            ],
            ]
          ];

          
        
        
        

$facultyList = $facultyData[$dept] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Faculty Details</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #fff8f2;
            padding: 30px;
        }

        h2{
            text-align: center;
            color: #d35400;
        }

        .faculty-container{
            max-width: 900px;
            margin: auto;
        }

        .faculty-card{
            display: flex;
            align-items: center;
            gap: 20px;
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .faculty-card img{
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 2px solid #ffd7b3;
        }

        .info{
            font-size: 18px;
            color: #5a3b1a;
        }

        .back-btn{
            display: block;
            width: fit-content;
            margin: 20px auto;
            padding: 10px 20px;
            background: #ff8c00;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<h2>👨‍🏫 Faculty Details - <?php echo strtoupper($dept); ?></h2>

<div class="faculty-container">
    <?php foreach($facultyList as $faculty): ?>
        <div class="faculty-card">
            <img src="<?php echo $faculty['photo']; ?>" alt="Faculty Photo">

            <div class="info">
                <p><b>Name:</b> <?php echo $faculty['name']; ?></p>
                <p><b>Phone:</b> <?php echo $faculty['phone']; ?></p>
                <p><b>Cabin:</b> <?php echo $faculty['cabin']; ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<a href="faculty.php" class="back-btn">⬅ Back to Departments</a>

</body>
</html>