# FONTANILLA_System1 — Clinic Patient Records (Main CRUD System)

Full CRUD web application for clinic patient records. Served on **port 80**.

## Features
- Create / Read / Update / Delete patient records
- Fields: Patient ID, Full Name, Age, Gender, Contact Number, Diagnosis, Assigned Doctor, Visit Date, Status (Active/Discharged)
- **Assigned Doctor dropdown is populated LIVE** from the Doctor Directory microservice (System 2) via `fetch_api.php`

## Run
This system depends on the Docker environment in `FONTANILLA_DockerCodebase` (MySQL on hostname `mysql`, DB `clinic_db`) and the System 2 API reachable at `http://nginx:81/api.php` inside the Docker network.

```bash
docker compose up -d --build   # from the DockerCodebase repo
# open http://localhost
```
