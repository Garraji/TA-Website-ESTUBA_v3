```
Table users {
  id bigint [pk]
  name varchar
  email varchar
  password varchar
  is_admin boolean
}

Table articles {
  id bigint [pk]
  title varchar
  slug varchar
  category varchar
  content longtext
  image varchar
  author varchar
  is_published boolean
}

Table galleries {
  id bigint [pk]
  title varchar
  slug varchar
  category varchar
  cover_image varchar
  date date
  is_published boolean
}

Table gallery_photos {
  id bigint [pk]
  gallery_id bigint [ref: > galleries.id]
  src varchar
  caption varchar
}

Table teachers {
  id bigint [pk]
  name varchar
  subject varchar
  photo varchar
  is_active boolean
}

Table curriculum_subjects {
  id bigint [pk]
  name varchar
  grade varchar
  hours_per_week varchar
}

Table schedules {
  id bigint [pk]
  class_grade tinyint
  academic_year varchar
  data json
}

Table extracurriculars {
  id bigint [pk]
  name varchar
  day varchar
  time_slot varchar
  instructor varchar
  is_active boolean
}

Table achievements {
  id bigint [pk]
  title varchar
  category varchar
  year smallint
  description text
}

Table facilities {
  id bigint [pk]
  name varchar
  image varchar
  description text
  is_active boolean
}

Table hero_slides {
  id bigint [pk]
  title varchar
  subtitle varchar
  image varchar
  is_active boolean
}

Table announcements {
  id bigint [pk]
  text text
  type varchar
  is_active boolean
}

Table stats {
  id bigint [pk]
  label varchar
  number integer
}

Table site_settings {
  id bigint [pk]
  key varchar
  value longtext
  group varchar
}

Table contact_messages {
  id bigint [pk]
  nama varchar
  email varchar
  subjek varchar
  pesan text
  is_read boolean
}

Ref: gallery_photos.gallery_id > galleries.id [delete: cascade]
```
