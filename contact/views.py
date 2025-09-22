from django.shortcuts import render, HttpResponseRedirect
from .models import Info
from django.core.mail import send_mail
from django.conf import settings


def send_message(request):
    myinfo = Info.objects.first()

    if request.method == 'POST':
        subject = request.POST['subject']
        message = request.POST['message']
        email = request.POST['email']
        
        send_mail(
            subject,
            message,
            email,
            [settings.EMAIL_HOST_USER],
           
        )
        return HttpResponseRedirect('/jobs/')
    else:
        return render(request,'contact/contact.html',{'myinfo':myinfo})