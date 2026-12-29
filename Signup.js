function User(firstName, initial, grade, school, username, password){

    this.firstName = firstName;
    this.initial = initial;
    this.grade = grade;
    this.school = school;
    this.username = username;
    this.password = password;
    this.groupList = [];
    
}

function UserDatabase() {
    this.userList = []
}

function Login() {
    Username = document.getElementById("Username").value;
    Password = document.getElementById("Password").value;

}





