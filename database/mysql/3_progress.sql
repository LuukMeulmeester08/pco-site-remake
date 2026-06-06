CREATE TABLE progress(
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    name TEXT,
    quarter TEXT,
    test TEXT,
    grade TEXT,
    ec TEXT,
    passed INTEGER
);
INSERT INTO progress (name, quarter, test, grade, ec, passed) VALUES
                                                                  ('PCO', 'Q1', 'Presentatie', '7,8', '2.5', 1),
                                                                  ('Computer Science Basics', 'Q1', 'Written knowledge test', '6,2', '5', 1),
                                                                  ('Programming Basics', 'Q1', 'Written knowledge test', '8,1', '5', 1),
                                                                  ('OOP', 'Q2', 'Presentatie en written knowledge test', '7,6', '10', 1),
                                                                  ('Framework Project 2', 'Q2', 'Groeppresentatie en portfolio', 'nvt', '10', 0),
                                                                  ('Business Understanding Basics', 'Q2', 'Video', 'nvt', '2.5', 0),
                                                                  ('Framework Project 1', 'Q2', 'Written knowledge test, presentatie en portfolio', '5,2', '10', 0),
                                                                  ('PPD', 'Hele jaar', 'Criterion referenced interview', 'nvt', '12.5', 0),
                                                                  ('Personality Week', 'Hele jaar', 'Portfolio', 'nvt', '1.25', 0),
                                                                  ('IT Personality', 'Hele jaar', 'Portfolio', 'nvt', '6', 0);