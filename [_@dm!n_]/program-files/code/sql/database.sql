/*#############################
###############################
###############################

  #   ####  #   # # ##  # #####
 # #  #   #  # #  # # # # #
##### #   # # # # # # # # #####
#   # #   # #   # # # # #     #
#   # ##### #   # # #  ## #####

###############################
###############################
#############################*/

create table admins (
    adminId int(3) not null auto_increment,
    adminFirstName varchar(40) unique,
    adminLastName varchar(40) not null unique,
    adminUserName varchar(40) not null,
    adminRole varchar(20) not null unique,
    adminPassword varchar(200) not null,
    accountCreationDate date not null,
    accountCreationTime time not null,
    accountStatus varchar(7) not null,
    accountStatusChange datetime not null,
    createdBy int(3),
    primary key (adminId),
    foreign key (adminId) references admins(adminId)
);

-- 
-- 
-- 
-- 

create table study_domains (
    studyDomainId int(2) not null auto_increment,
    studyDomainDesignation varchar(40) not null unique,
    onTheAT datetime not null,
    addedBy int(3) not null,
    primary key (studyDomainId),
    foreign key (addedBy) references admins(adminId)
);

create table courses (
    courseId int(2) not null auto_increment,
    studyDomainId int(2) not null unique,
    courseName varchar(40) not null unique,
    onTheAT datetime not null,
    writtenBy int(3) not null,
    primary key (courseId),
    foreign key (studyDomainId) references study_domains(studyDomainId),
    foreign key (writtenBy) references admins(adminId)
);

create table schools (
    schoolId int(4) not null auto_increment,
    schoolPhoto varchar(4000),
    schoolName varchar(30) not null unique,
    schoolCountry varchar(30) not null,
    schoolCity varchar(30) not null,
    schoolPostalCode int(5) not null,
    schoolAddress varchar(60) not null,
    onTheAT datetime not null,
    writtenBy int(3) not null,
    primary key (schoolId),
    foreign key (writtenBy) references admins(adminId)
);

create table classes (
    classId int(2) not null auto_increment,
    classDesignation varchar(20) not null unique,
    onTheAT datetime not null,
    writtenBy int(3) not null,
    primary key (classId),
    foreign key (writtenBy) references admins(adminId)
);

create table scholarship_students (
    ssId int(10) not null auto_increment,
    applicationId int(10) not null unique,
    ssFirstName varchar(40) unique,
    ssLastName varchar(40) not null unique,
    ssCourse int(2) not null unique unique,
    ssSchoolId int(4) not null unique unique,
    -- ssClassId int(2) not null unique,
    scholarshipStatus varchar(20) not null,
    onTheAT datetime not null unique,
    writtenBy int(3) not null unique,
    primary key (ssId),
    foreign key (applicationId) references applications(applicationId),
    foreign key (ssSchoolId) references schools(schoolId),
    -- foreign key (ssClassId) references classes(classId),
    foreign key (writtenBy) references admins(adminId)
);

-- create table class_bts1 ();
-- create table class_l1 ();
-- create table class_bts2 ();
-- create table class_l2 ();
-- create table class_lpro ();
-- create table class_licence ();


-- 
-- 
-- 

create table manual (
    manualId int(2) not null auto_increment,
    contentTitle varchar(40) not null,
    manualContent varchar(3000) not null,
    manualDateTime datetime not null,
    writtenBy int(3),
    primary key (manualId),
    foreign key (writtenBy) references admins(adminId)
);


create table bourses (
    bourseId int(1) not null auto_increment,
    bourseTitle varchar(20) not null unique,
    bourseContent varchar(500) not null,
    bourseAdvantage1 varchar(50) not null,
    bourseAdvantage2 varchar(50) not null,
    bourseAdvantage3 varchar(50) not null,
    bourseAdvantage4 varchar(50),
    bourseAdvantage5 varchar(50),
    bourseAdvantage6 varchar(50),
    onTheAT datetime not null,
    writtenBy int(3) not null,
    primary key (bourseId),
    foreign key (writtenBy) references admins(adminId)
);


<th class="small-width">Id</th>
<th>Date de rendez-vous</th>
<th>Candidat</th>
<th>Date et heure de programmation</th>
<th>Statut</th>
<th>Programmé par (admin N°)</th>

create table appointments (
    appointmentId int(10) not null auto_increment,
    appointmentDate datetime not null,
    appointmentTime time not null,
    appointer int(10) not null,
    appointmentStatus varchar(20) not null,
    appointedBy int(3) not null,
    primary key (appointmentId),
    foreign key (appointer) references applications(applicationId),
    foreign key (appointedBy) references admins(adminId)
);

create table announces (
    announceId int(7) not null auto_increment,
    announcePhoto varchar(4000) not null,
    announceName varchar(30) not null unique,
    announceContent varchar(1000) not null,
    announceDateTime datetime not null unique,
    announceStartDateTime datetime not null unique,
    announceEndDateTime datetime not null unique,
    writtenBy int(3) not null,
    primary key (announceId),
    foreign key (writtenBy) references admins(adminId)
);
alter table announces drop column announceStartDateTime;
alter table announces drop column announceEndDateTime;
alter table announces add column announceStatus varchar(20) not null;

create table faq (
    faqId int(2) not null auto_increment,
    faqQuestion varchar(30) not null unique,
    faqAnswer varchar(100) not null,
    faqDateTime datetime not null,
    addedBy int(3) not null,
    primary key (faqId),
    foreign key (addedBy) references admins(adminId)
);
alter table faq add column onTheAT datetime not null;

create table about (
    aboutId int(1) not null auto_increment,
    aboutContent varchar(4000) not null unique,
    aboutDateTime datetime not null,
    writtenBy int(3) not null,
    primary key (aboutId),
    foreign key (writtenBy) references admins(adminId)
);
alter table about add column onTheAT datetime not null;
alter table about add column writtenBy int(3) not null;
alter table about add foreign key (writtenBy) references admins(adminId);
alter table about modify column aboutContent varchar(4000) not null;

create table messages (
    messageId int(16) not null auto_increment,
    adminId int(255) not null,
    userId int(255) not null,
    messageSubject varchar(80) not null,
    messageContent varchar(100) not null,
    messageDateTime datetime not null,
    primary key (messageId),
    foreign key (adminId) references admins(adminId),
    foreign key (userId) references users (userId)
);

create table testimonies (
	testimonyId int(5) not null auto_increment,
    testimonyTestifier varchar(20) not null,
    testimonyContent varchar(800) not null,
    testimonyDateTime datetime not null,
    addedBy int(3) not null,
    primary key (testimonyId),
    foreign key (addedBy) references admins(adminId)
);

create table privacy_policy (
    ppId int(2) not null auto_increment,
    ppContent varchar(4000) not null,
    writtenBy int(3) not null,
    onTheAT datetime not null,
    primary key (ppId),
    foreign key (writtenBy) references admins(adminId)
);
alter table privacy_policy drop column ppTitle;
alter table privacy_policy drop column ppSubTitle;
alter table privacy_policy add column onTheAT datetime not null;
alter table privacy_policy add column writtenBy int(3) not null;
alter table privacy_policy add foreign key (writtenBy) references admins(adminId);
alter table privacy_policy modify column ppContent varchar(4000) not null;

create table terms (
    termId int(2) not null auto_increment,
    termContent varchar(4000) not null,
    writtenBy int(3) not null,
    onTheAT datetime not null,
    primary key (termId),
    foreign key (writtenBy) references admins(adminId)
);
alter table terms drop column termTitle;
alter table terms drop column termSubTitle;
alter table terms add column onTheAT datetime not null;
alter table terms add column writtenBy int(3) not null;
alter table terms add foreign key (writtenBy) references admins(adminId);
alter table terms modify column termContent varchar(4000) not null;

create table legal_mentions (
    lmId int(2) not null auto_increment,
    websiteEditor varchar(20) not null,
    societyInformations varchar(100) not null,
    societyEmail varchar(20) not null,
    societyPhoneNumber int(14) not null,
    onTheAT datetime not null,
    writtenBy int(3) not null,
    primary key (lmId),
    foreign key (writtenBy) references admins(adminId)
);








/*###########################
#############################
#############################

#   #  #### ##### #####  ####
#   # #     #     #   # #
#   # ####  ####  ####  #### 
#   #     # #     #   #     #
##### ####  ##### #   # #### 
#############################
#############################
###########################*/




-- create database dobas;
-- use dobas;

create table users (
    userId int(10) not null auto_increment,
    userName varchar(16) not null unique,
    userPhoneNumber int(12) not null unique,
    userEmailAddress varchar(40) unique,
    userPassword varchar(100) not null unique,
    confirmationToken varchar(100) default null,
    confimationDateAndTime datetime default null,
    resetToken varchar(100) default null,
    lastReset datetime default null,
    rememberMe varchar(100) default null,
    accountCreationDate date not null,
    accountCreationTime time not null,
    accountStatus varchar(7) not null,
    accountStatusChange datetime not null,
    primary key (userId)
);

-- alter table users add columns confirmation_token after userPassword;

create table applications (
    applicationId int(10) not null auto_increment,
    applicantId int(10) not null unique,
    applicantIdPhoto varchar(4000) not null,
    applicantFirstName varchar(25),
    applicantLastName varchar(25) not null,
    applicantBirthDate date not null,
    applicantBirthPlace varchar(30) not null,
    applicantSex varchar(8) not null,
    applicantHandwrittenDemand blob, -- pdf file
    applicantWish1 varchar(30) not null,
    applicantWish2 varchar(30),
    applicantWish3 varchar(30),
    applicantHSDNotes blob not null,  -- pdf file
    applicantHSDAttestation blob not null,  -- pdf file
    applicantCriminalRecord blob not null,  -- pdf file
    applicantCertificateOfNationality blob not null,  -- pdf file
    applicantMedicalCertificate blob not null,  -- pdf file
    applicantHIVTest blob,  -- pdf file
    applicantVaccinationBooklet blob,  -- pdf file
    applicationDateTime datetime not null,
    applicationStatus varchar(15) not null,
    adminId int(3),
    primary key (applicationId),
    foreign key (applicantId) references users(userId),
    foreign key (adminId) references admins(adminId)
);
alter table applications modify column adminId int(3);

-- drop table admins;
-- drop table applicants;
-- drop table schools;
-- drop table users;
-- drop table work;
-- drop table services;
-- drop table course;








/*#############################
###############################
###############################

  #   ##### #   # # ##  # #####
 # #  #   #  # #  # # # # #
##### #   # # # # # # # # #####
#   # #   # #   # # # # #     #
#   # ##### #   # # #  ## #####

###############################
###############################
#############################*/

create table allowances (
    allowanceId int(255) not null auto_increment,
    adminId int(255) not null unique,
    applicationId int(255) not null unique,
    primary key (allowanceId)
);

















