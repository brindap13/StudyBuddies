const mysql = require('sqlite');
const connection = mysql.createConnection({
    host: 'localhost',
    user: 'bpotluri13',
    password: 'ducksrthebest',
    database: 'brindaDatabase'
});

const connect = async() => {
    try{
        await mysql.connect(config);
    }
    catch(err) {
        console.error(err)
    }
}