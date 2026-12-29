function Group(name, subject, description, studentLimit, isPrivate) {

    this.subject = subject;
    this.description = description;
    this.studentLimit = studentLimit;
    this.name = name;
    this.isPrivate = isPrivate;
    this.students = [];
    this.id = name + numGroups;

    this.setName = function(n){
        this.name = n;
    }

    this.setSubject = function(n){
        this.subject = s;
    }

    this.setdescription = function(d){
        this.description = d;
    }

    this.setStudentLimit = function(l){
        this.studentLimit = l;
    }

    this.setIsPrivate = function(p){
        this.isPrivate = p;
    }

}

function GroupDatabase(){
    this.groupList = [];
    this.addGroup = function(group){
        this.groupList.push(group);
    }
}


var form = document.getElementById("groupForm");
var db = new GroupDatabase();
function GroupCreator() {
    console.log("Hello");
    const group1 = new Group(document.getElementById("gName").value, document.getElementById("subject").value, document.getElementById("description").value, document.getElementById("limit").value, document.getElementById("private").value);
    db.addGroup(group1);
}