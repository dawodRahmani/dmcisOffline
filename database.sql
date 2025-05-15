
   
            $table->id();
            $table->string('full_name');
            $table->string('surname');
            $table->date('age')->nullable();
            $table->enum('sex', ['M', 'F']);
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed', 'unknown'])->nullable();
            $table->string('phone', 20)->nullable();
            $table->enum('blood_type', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', 'Unknown'])->nullable();
            $table->string('address')->nullable();
            $table->string('patient_code', 50)->unique();
            $table->timestamps();
        
create table patient_history (
    id int primary key,
    history text,
    created_at timestamp,
    updated_at timestamp
);

create table patient_history_details (
    id int primary key,
    patient_id int, forign key,
    patient_history_id int, forign key,
    positive boolean, default 0,
    detail text,
    created_at timestamp,
    updated_at timestamp
);

services that is needed table 
3 
1 kashida 100
2 bleach 100
3 kashida and bleach 100 
patient_services (
    id int primary key,
    patient_id int, forign key,
    service_id int, forign key,
    doctor_id int, forign key,
    tooth_id int, forign key,
    description text,
    date date,
    created_at timestamp,
    updated_at timestamp
);

create table teeth (
    id int primary key,
    tooth_number int,
    tooth_name text,
    q_no int 
    created_at timestamp,
    updated_at timestamp
);
create table services (
    id int primary key,
    name text,
    cost int,
    created_at timestamp,
    updated_at timestamp
);


create table payment(
    id int primary key,
    patient_id int, forign key,
    amount int, 300
    date date,
    created_at timestamp,
    updated_at timestamp
);
CREATE TABLE payment_allocations (
    id INT PRIMARY KEY,
    payment_id INT REFERENCES payments(id),
    patient_service_id INT REFERENCES patient_services(id),
    amount INT
); 100

CREATE TABLE appointments (
    id INT PRIMARY KEY,
    patient_id INT REFERENCES patients(id),
    doctor_id INT,
    appointment_date DATE,
    appointment_time TIME,
    status TEXT DEFAULT 'scheduled',  -- scheduled, completed, canceled, no-show, etc.
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);


tretmentplan table
 start_date 
 end_date 
 dontor_id
 status  (prgress, completed, canceled)
 description
 

 //problems if a teeth has multiple services then what?
 // if it want to perform an action to all teeth then what ?
 add some more quadrant for extra services .
 like all quadrants or a custom one for user and .....