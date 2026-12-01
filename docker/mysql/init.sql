USE library;

CREATE table books (
        id int primary key auto_increment,
        title varchar(255) not null,
        author varchar(255) not null,
        published_year YEAR not null,
        genre varchar(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)