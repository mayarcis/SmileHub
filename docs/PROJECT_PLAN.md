# SmileHub – Development Plan

## Product objective
A bilingual dental clinic website that lets patients register or sign in with Google, browse dental services and doctors, check real availability for a selected doctor/service/date, and request an appointment. Clinic administrators manage appointment status and clinic data. Doctors can review their assigned schedule.

## Milestones mapped to the course
1. Proposal and requirement analysis: business problem, FR/NFR, entities, ERD.
2. Solution design and prototype: interface map, navigation, page designs, local prototype.
3. Development and implementation: PHP API, MySQL, authentication, booking workflow, dashboards; initial cloud deployment.
4. Completion and deployment: testing, security review, final cloud deployment, report, presentation.

## Suggested team split (3 students)
- Student 1 / Team leader: project coordination, database design, PHP API and deployment integration.
- Student 2: public frontend, bilingual experience, responsive UI, authentication screens.
- Student 3: patient/admin/doctor dashboards, appointment workflow, testing and documentation.
All members should understand and present their own work and participate in integration and deployment.

## Functional scope
- Patient registration, login, Google sign-in and logout.
- Browse services and doctors.
- Select service, doctor, date and an available time slot.
- Server validates working hours and conflicting pending/confirmed appointments.
- Appointment request starts as Pending.
- Patient views and cancels eligible future appointments.
- Admin reviews and confirms/cancels/completes appointments.
- Doctor views appointments assigned to their doctor profile.
- Admin manages doctors (profile, schedule, login), services, patients and contact messages.

## Non-functional scope
- Responsive design and bilingual UI.
- Password hashing and prepared SQL statements.
- Session-based authentication, CSRF protection, role checks.
- Referential integrity and server-side validation.
- Maintainable separation of pages, API, configuration and database.
- Public cloud availability with HTTPS.

## Known integrations still requiring setup
- Google OAuth client ID and allowed origins.
- SMTP provider for email verification and password reset.
- Production database credentials and HTTPS hosting.
- Replace sample content, prices, photos, contact information and clinic hours with approved clinic data.
