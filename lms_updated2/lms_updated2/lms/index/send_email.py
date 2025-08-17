import smtplib
from email.mime.text import MIMEText
import sys
import os
app_password = os.getenv('EMAIL_APP_PASSWORD')

# Check if enough arguments are provided
if len(sys.argv) != 7:
    print("❌ Error: Expected 6 arguments (to_email, student_name, book_title, isbn, issue_date, return_date)")
    sys.exit(1)

# Extract arguments
to_email = sys.argv[1]
student_name = sys.argv[2]
book_title = sys.argv[3]
isbn = sys.argv[4]
issue_date = sys.argv[5]
return_date = sys.argv[6]

# Email configuration
from_email = 'adhwikaaa@gmail.com'
app_password = os.getenv('EMAIL_APP_PASSWORD')

# Email content
message = f"""Dear {student_name},

Your book "{book_title}" (ISBN: {isbn}) has been successfully issued on {issue_date}.
Please return it by {return_date}.

Thank you!
Library Management System"""

msg = MIMEText(message)
msg['Subject'] = 'Book Issued Successfully'
msg['From'] = from_email
msg['To'] = to_email

# Send the email
try:
    server = smtplib.SMTP('smtp.gmail.com', 587)
    server.starttls()
    server.login(from_email, app_password)
    server.send_message(msg)
    server.quit()
    print("✅ Email sent successfully!")
except Exception as e:
    print(f"❌ Failed to send email: {e}")
    sys.exit(1)