
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-g">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Online Resume Builder</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h2>Online Resume Builder</h2>
<form action="generate_resume.php" method="post" enctype="multipart/form-data">
<label for="name">full Name</label>
<input type="text" id="name" name="name" required>

<label for="email">Email id</label>
<input type="email" id="email" name="email" required>


<label for="phone">Phone number</label>
<input type="number" id="phone" name="phone" required>


<labelfor="address">Address</label>
<input type="text" name="address" id="address" required>


<label for="summary">Profile Summary</label>
<textarea type="text" name="summary" id="summary" placeholder="write a short summary about yourself..." required></textarea>

<label for="education">Education</label>
<textarea type="text" name="education" id="education" placeholder="list your educational background..." required></textarea>


<label for="experience">Work Experience</label>
<textarea type="text" name="experience" id="experience" placeholder="list your work experiences..." required></textarea>

<label for="skills">Skills</label>
<textarea type="text" name="skills" id="skills" placeholder="add your skills..." required></textarea>

<label for="template">Choose Template:</label>
<select type="template" id="template" required>
  <option value="classic">Classic Template</option>
  <option value="modern">Modern Template</option>
  <option value="minimal">Minimal Template</option>
</select>

<label for="profile_picture">upload profile picture</label>
<input type="file" name="profile_picture" id="profile_picture" required>

<button type="submit">Generate Resume </button>

</form>
</body>
</html>
