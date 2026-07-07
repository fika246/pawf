from django.http import HttpResponse
from django.shortcuts import render


def home_page_view(request):
	return HttpResponse("Homepage")


def about_page_view(request):
	context = {
		"name": "Nur Fika Prihatin",
		"age": 24,
	}
	return render(request, "pages/about.html", context)
