CREATE TABLE blogposts (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    title TEXT,
    blog TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    status TEXT

);
INSERT INTO blogposts (title, blog, status) VALUES
                                                ( 'post', 'goedemorgen', 'published'
                                                   )