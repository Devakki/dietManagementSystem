# API Testing in VS Code

## Setup Instructions

### 1. Install REST Client Extension

1. Open VS Code
2. Go to Extensions (Ctrl+Shift+X or Cmd+Shift+X)
3. Search for "REST Client"
4. Install the extension by Huachao Mao

### 2. Open the API Test File

1. Open the file: `laravel/api-tests.http`
2. You'll see all the API endpoints ready to test

## How to Test

### Step 1: Create a Test Patient

1. Go to your Filament admin panel: `http://localhost:8000/admin`
2. Click on "Patient Directory"
3. Click "New Patient"
4. Fill in:
   - Name: Test Patient
   - Gender: Select one
   - Mobile Number: `1234567890`
   - Password: `password123`
   - Age: 30
   - Weight: 75
   - Height: 170
5. Click "Create"

### Step 2: Login to Get Token

1. In `api-tests.http`, find the **Login** section
2. Click on "Send Request" (appears above the request)
3. You'll see a response with a token like this:
   ```json
   {
     "token": "1|abcdefgh123456789...",
     "token_type": "Bearer",
     "patient": { ... }
   }
   ```
4. Copy the token value

### Step 3: Update Token Variable

1. Go to the top of `api-tests.http`
2. Find this line: `@token = your-token-here`
3. Replace with your actual token: `@token = 1|abcdefgh123456789...`

### Step 4: Test Other Endpoints

Now you can click "Send Request" on any endpoint and it will use your token automatically!

## Quick Test Checklist

✅ **Authentication**
- [ ] Login with mobile_number + password
- [ ] Get authenticated patient info (`/me`)
- [ ] Logout

✅ **Profile**
- [ ] Get profile
- [ ] Update profile (name, weight, height)
- [ ] Get progress data

✅ **Diet Plans**
- [ ] List all diet plans
- [ ] Get active diet plan
- [ ] View specific diet plan

✅ **Meetings**
- [ ] List all meetings
- [ ] Get upcoming meetings
- [ ] View meeting details

✅ **Payments**
- [ ] List payment history
- [ ] View payment details

✅ **Exercise Logs**
- [ ] List exercise logs
- [ ] Create new exercise log
- [ ] Update exercise log
- [ ] Delete exercise log

✅ **Queries**
- [ ] List all queries
- [ ] Submit new query
- [ ] View query details

## Tips

### Multiple Environments

You can switch between local and production:

```http
# Local Development
@baseUrl = http://localhost:8000/api/v1

# Production
# @baseUrl = https://zalakvaghasia.com/api/v1
```

Just comment/uncomment the line you want to use.

### Save Responses

After sending a request:
1. Right-click on the response
2. Select "Save Response" or "Save Response Body"
3. Save as JSON file for later reference

### View Response Times

The REST Client shows:
- HTTP status code
- Response time
- Response size

### Common Status Codes

- **200 OK** - Success
- **201 Created** - Resource created successfully
- **401 Unauthorized** - Token missing or invalid
- **404 Not Found** - Resource doesn't exist
- **422 Unprocessable Entity** - Validation errors

## Troubleshooting

### "401 Unauthorized" Error

**Solution:** Your token expired or is invalid
1. Login again to get a new token
2. Update the `@token` variable

### "404 Not Found" Error

**Solution:** Check the URL and resource ID
1. Make sure the resource exists (e.g., diet plan ID 1)
2. Verify the endpoint URL is correct

### "422 Validation Error"

**Solution:** Check request body
1. Read the error message
2. Fix the validation errors (missing fields, wrong format, etc.)

### "CORS Error"

**Solution:** Update CORS config
1. Open `laravel/config/cors.php`
2. Make sure `paths` includes `'api/*'`
3. Set `allowed_origins` to `['*']` for testing

## Next Steps

After testing the API:
1. Start building the React Native app
2. Use the same endpoints in your mobile app
3. All requests need the `Authorization: Bearer {token}` header

## Example: Complete User Flow Test

```http
# 1. Login
POST {{baseUrl}}/login
Content-Type: application/json

{
  "mobile_number": "1234567890",
  "password": "password123",
  "device_name": "VS Code Testing"
}

# Copy token from response, update @token variable

# 2. Get Profile
GET {{baseUrl}}/profile
Authorization: Bearer {{token}}

# 3. Log Exercise
POST {{baseUrl}}/exercise-logs
Authorization: Bearer {{token}}
Content-Type: application/json

{
  "exercise_type": "Walking",
  "duration_minutes": 30,
  "calories_burned": 150,
  "exercise_date": "2026-04-24",
  "exercise_time": "07:30"
}

# 4. Ask Doctor
POST {{baseUrl}}/queries
Authorization: Bearer {{token}}
Content-Type: application/json

{
  "subject": "Diet Question",
  "message": "Can I have more fruits?"
}
```

Happy Testing! 🚀
