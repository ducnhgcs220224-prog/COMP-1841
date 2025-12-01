<?php


function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}



function allQuestions($pdo) {

    $sql = 'SELECT 
                coursework_table.id, 
                coursework_table.questiontext, 
                coursework_table.questiondate,
                coursework_table.image, 
                coursework_table.authorid, 
                author.name AS authorName, 
                author.email, 
                category.categoryName 
            FROM 
                coursework_table
            LEFT JOIN 
                author ON coursework_table.authorid = author.id
            LEFT JOIN 
                category ON coursework_table.categoryid = category.id
            ORDER BY coursework_table.questiondate DESC'; 
            
    $questions = query($pdo, $sql);
    return $questions->fetchAll(PDO::FETCH_ASSOC);
}

function getQuestion($pdo, $id) {
    $parameters = [':id' => $id];
    $sql = 'SELECT * FROM coursework_table WHERE id = :id';
    $query = query($pdo, $sql, $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);
}

function allAuthors($pdo) {
    $authors = query($pdo, 'SELECT * FROM author');
    return $authors->fetchAll(PDO::FETCH_ASSOC);
}

function allCategories($pdo) {
    $categories = query($pdo, 'SELECT * FROM category');
    return $categories->fetchAll(PDO::FETCH_ASSOC);
}

function totalQuestions($pdo) {
    $query = query($pdo, 'SELECT COUNT(*) FROM coursework_table');
    $row = $query->fetch();
    return $row[0];
}



function insertQuestion($pdo, $text, $authorId, $categoryId, $imageName) {
    $sql = 'INSERT INTO coursework_table SET
            questiontext= :questiontext,
            questiondate= CURDATE(),
            authorid = :authorid,
            categoryid = :categoryid,
            image= :image';
            
    $parameters = [
        ':questiontext' => $text,
        ':authorid' => $authorId,
        ':categoryid' => $categoryId,
        ':image' => $imageName
    ];
    
    query($pdo, $sql, $parameters);
}

function updateQuestion($pdo, $id, $text, $authorId, $categoryId, $imageName) {
    $sql = 'UPDATE coursework_table SET 
                questiontext = :questiontext,
                authorid = :authorid,
                categoryid = :categoryid,
                image = :image
            WHERE id = :id';
    
    $parameters = [
        ':questiontext' => $text,
        ':authorid' => $authorId,
        ':categoryid' => $categoryId,
        ':image' => $imageName,
        ':id' => $id
    ];
    
    query($pdo, $sql, $parameters);
}

function deleteQuestion($pdo, $id) {
    $sql = 'DELETE FROM coursework_table WHERE id = :id';
    $parameters = [':id' => $id];
    query($pdo, $sql, $parameters);
}



function allMessages($pdo) {
    $sql = 'SELECT * FROM contact_messages ORDER BY date_sent DESC';
    $messages = query($pdo, $sql);
    return $messages->fetchAll(PDO::FETCH_ASSOC);
}

function insertMessage($pdo, $name, $email, $subject, $message) {
    $sql = 'INSERT INTO contact_messages SET
            name = :name,
            email = :email,
            subject = :subject,
            message = :message,
            date_sent = CURDATE()';
            
    $parameters = [
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message
    ];
    
    query($pdo, $sql, $parameters);
}

function deleteMessage($pdo, $id) {
    $sql = 'DELETE FROM contact_messages WHERE id = :id';
    $parameters = [':id' => $id];
    query($pdo, $sql, $parameters);
}


function insertUser($pdo, $name, $email, $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = 'INSERT INTO author SET
            name = :name,
            email = :email,
            password = :password';
            
    $parameters = [
        ':name' => $name,
        ':email' => $email,
        ':password' => $hashedPassword
    ];
    
    query($pdo, $sql, $parameters);
}


function getUserByEmail($pdo, $email) {
    $parameters = [':email' => $email];
    $sql = 'SELECT * FROM author WHERE email = :email';
    $query = query($pdo, $sql, $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);
}


function getUser($pdo, $id) {
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM author WHERE id = :id', $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);
}


function updateUser($pdo, $id, $name, $email, $password = null) {
    if (!empty($password)) {

        $sql = 'UPDATE author SET 
                name = :name, 
                email = :email, 
                password = :password 
                WHERE id = :id';
        $parameters = [
            ':name' => $name,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':id' => $id
        ];
    } else {

        $sql = 'UPDATE author SET 
                name = :name, 
                email = :email 
                WHERE id = :id';
        $parameters = [
            ':name' => $name,
            ':email' => $email,
            ':id' => $id
        ];
    }
    
    query($pdo, $sql, $parameters);
}

// Xóa User
function deleteUser($pdo, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM author WHERE id = :id', $parameters);
}



function getCategory($pdo, $id) {
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM category WHERE id = :id', $parameters);
    return $query->fetch(PDO::FETCH_ASSOC);
}

function insertCategory($pdo, $name) {
    $sql = 'INSERT INTO category SET categoryName = :name';
    $parameters = [':name' => $name];
    query($pdo, $sql, $parameters);
}

function updateCategory($pdo, $id, $name) {
    $sql = 'UPDATE category SET categoryName = :name WHERE id = :id';
    $parameters = [
        ':name' => $name,
        ':id' => $id
    ];
    query($pdo, $sql, $parameters);
}

function deleteCategory($pdo, $id) {
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM category WHERE id = :id', $parameters);
}
?>