# API Documentation

## Authentication

### Register
- **URL**: `/api/auth.php`
- **Method**: `POST`
- **Body**:
  ```json
  {
    "action": "register",
    "name": "John Doe",
    "email": "john@example.com",
    "password": "secretpassword"
  }
  ```

### Login
- **URL**: `/api/auth.php`
- **Method**: `POST`
- **Body**:
  ```json
  {
    "action": "login",
    "email": "john@example.com",
    "password": "secretpassword"
  }
  ```

## Members (Admin Only)

### Get All Members
- **URL**: `/api/members.php`
- **Method**: `GET`

### Add Member
- **URL**: `/api/members.php`
- **Method**: `POST`
- **Body**:
  ```json
  {
    "name": "Jane Doe",
    "email": "jane@example.com",
    "start_date": "2023-10-27"
  }
  ```

### Renew Membership
- **URL**: `/api/members.php`
- **Method**: `PUT`
- **Body**:
  ```json
  {
    "id": 1,
    "action": "renew"
  }
  ```

### Delete Member
- **URL**: `/api/members.php`
- **Method**: `DELETE`
- **Body**:
  ```json
  {
    "id": 1
  }
  ```

## Dashboard

### Get Stats / Data
- **URL**: `/api/dashboard.php?role={role}&user_id={id}`
- **Method**: `GET`
- **Params**:
  - `role`: 'admin' or 'member'
  - `user_id`: ID of the logged-in user
