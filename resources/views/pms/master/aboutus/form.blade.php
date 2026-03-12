@extends('pms.layouts.app')
@section('content')
    <style>
        .upload-wrapper {
            border: 2px dashed #C7C7C7;
            border-radius: 5px;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 15px;
            user-select: none;
            background-color: #fff;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .upload-wrapper input[type=file] {
            position: absolute;
            height: 100%;
            width: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .upload-wrapper.is-invalid {
            border-color: #dc3545;
        }

        .upload-info {
            z-index: 1;
            pointer-events: none;
        }

        .imagePreview {
            position: relative;
            width: 100%;
            height: 300px;
            overflow: hidden;
        }

        .imagePreview img {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: translate(-50%, -50%);
        }

        .remove-preview {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            font-size: 18px;
            line-height: 30px;
            text-align: center;
            cursor: pointer;
            z-index: 3;
        }
    </style>

    <section class="section">
        <div class="container-fluid">
            <div class="title">
                <div class="row gx-2 align-items-center">
                    <div class="col">
                        <h1 class="fs-5 mb-0">{{ isset($detail->id) ? 'Modify About Us' : 'Add About Us' }}</h1>
                    </div>
                </div>
            </div>

            <div class="content-box p-3">
                <div class="form-box">
                    <form action="{{ route('pms.aboutus.save', $detail->id ?? '') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $detail->id ?? '' }}">

                        <div class="row">
                            <!-- Title -->
                            <div class="col-6">
                                <div class="form-field">
                                    <label for="title">Title<sup>*</sup></label>
                                    <input type="text" name="title" value="{{ old('title', $detail->title ?? '') }}"
                                        class="form-control @error('title') is-invalid @enderror">
                                </div>
                            </div>
                             
                            <div class="col-6">
                                {{-- <div class="form-field">
                                    <label for="">Banner Image<sup>*</sup></label>
                                    <input type="file" name="" id="" class="form-control">
                                </div> --}}
                            <div class="form-field">
                            <label for="image">Main Image<sup>*</sup></label>
                            <input type="file" name="image" accept="image/*"
                                class="form-control @error('image') is-invalid @enderror"
                                onchange="previewImage(this, 'mainImagePreview')">
                                <div class="mt-2">
                                    <img id="mainImagePreview"
                                        src="{{ !empty($detail->image) ? asset('storage/' . $detail->image) : '' }}"
                                        alt="Main Image" width="150"
                                        style="{{ empty($detail->image) ? 'display:none;' : '' }}">
                                </div>
                            </div>
                            </div>
                        
                        </div>

                        <div class="row">
                                <!-- Short Description -->
                            <div class="col-12">
                                <div class="form-field">
                                    <label for="short_description">Short Description<sup>*</sup></label>
                                    <textarea name="short_description" id="short_description" class="form-control h-auto" rows="6">
                                        {{ old('short_description', $detail->short_description ?? '') }}
                                    </textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Properties -->
                            <div class="col-4">
                                <div class="form-field">
                                    <label for="properties">Properties<sup>*</sup></label>
                                    <input type="text" name="properties"
                                        value="{{ old('properties', $detail->properties ?? '') }}" class="form-control  @error('properties') is-invalid @enderror">
                                </div>
                                <div class="form-field">
                                    <label for="properties_count">Properties Count<sup>*</sup></label>
                                    <input type="text" name="properties_count"
                                        value="{{ old('properties_count', $detail->properties_count ?? '') }}"
                                        class="form-control  @error('properties_count') is-invalid @enderror">
                                </div>
                                <div class="form-field">
                                    <label for="properties_icon">Properties Icon<sup>*</sup></label>
                                    <input type="file" name="properties_icon" accept="image/*" class="form-control  @error('properties_icon') is-invalid @enderror"
                                        onchange="previewImage(this, 'propertiesIconPreview')">
                                    <div class="mt-2">
                                        <img id="propertiesIconPreview"
                                            src="{{ !empty($detail->properties_icon) ? asset('storage/' . $detail->properties_icon) : '' }}"
                                            alt="Properties Icon" width="100"
                                            style="{{ empty($detail->properties_icon) ? 'display:none;' : '' }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Happy Guests -->
                            <div class="col-4">
                                <div class="form-field">
                                    <label for="happy_guests">Happy Guests<sup>*</sup></label>
                                    <input type="text" name="happy_guests"
                                        value="{{ old('happy_guests', $detail->happy_guests ?? '') }}" class="form-control @error('happy_guests') is-invalid @enderror">
                                </div>
                                <div class="form-field">
                                    <label for="happy_guests_count">Happy Guests Count<sup>*</sup></label>
                                    <input type="text" name="happy_guests_count"
                                        value="{{ old('happy_guests_count', $detail->happy_guests_count ?? '') }}"
                                        class="form-control @error('happy_guests_count') is-invalid @enderror">
                                </div>
                                <div class="form-field">
                                    <label for="happy_guests_icon">Happy Guests Icon<sup>*</sup></label>
                                    <input type="file" name="happy_guests_icon" accept="image/*" class="form-control @error('happy_guests_icon') is-invalid @enderror"
                                        onchange="previewImage(this, 'happyGuestsIconPreview')">
                                    <div class="mt-2">
                                        <img id="happyGuestsIconPreview"
                                            src="{{ !empty($detail->happy_guests_icon) ? asset('storage/' . $detail->happy_guests_icon) : '' }}"
                                            alt="Happy Guests Icon" width="100"
                                            style="{{ empty($detail->happy_guests_icon) ? 'display:none;' : '' }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Hosting Experience -->
                            <div class="col-4">
                                <div class="form-field">
                                    <label for="hosting_experience">Hosting Experience<sup>*</sup></label>
                                    <input type="text" name="hosting_experience"
                                        value="{{ old('hosting_experience', $detail->hosting_experience ?? '') }}"
                                        class="form-control @error('hosting_experience') is-invalid @enderror">
                                </div>
                                <div class="form-field">
                                    <label for="hosting_experience_count">Hosting Experience Count<sup>*</sup></label>
                                    <input type="text" name="hosting_experience_count"
                                        value="{{ old('hosting_experience_count', $detail->hosting_experience_count ?? '') }}"
                                        class="form-control @error('hosting_experience_count') is-invalid @enderror">
                                </div>
                                <div class="form-field">
                                    <label for="hosting_experience_icon">Hosting Experience Icon<sup>*</sup></label>
                                    <input type="file" name="hosting_experience_icon" accept="image/*"
                                        class="form-control  @error('hosting_experience_icon') is-invalid @enderror"
                                        onchange="previewImage(this, 'hostingExperienceIconPreview')">
                                    <div class="mt-2">
                                        <img id="hostingExperienceIconPreview"
                                            src="{{ !empty($detail->hosting_experience_icon) ? asset('storage/' . $detail->hosting_experience_icon) : '' }}"
                                            alt="Hosting Experience Icon" width="100"
                                            style="{{ empty($detail->hosting_experience_icon) ? 'display:none;' : '' }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="form-field mt-3">
                            <label for="description">Description<sup>*</sup></label>
                            <textarea name="description" id="description" class="form-control h-auto" rows="14">
            {{ old('description', $detail->description ?? '') }}
        </textarea>
                        </div>

                        <!-- Main Image Upload -->
                        {{-- <div class="form-field mt-4">
                            <label for="image">Main Image<sup>*</sup></label>
                            <input type="file" name="image" accept="image/*"
                                class="form-control @error('image') is-invalid @enderror"
                                onchange="previewImage(this, 'mainImagePreview')">
                            <div class="mt-2">
                                <img id="mainImagePreview"
                                    src="{{ !empty($detail->image) ? asset('storage/' . $detail->image) : '' }}"
                                    alt="Main Image" width="150"
                                    style="{{ empty($detail->image) ? 'display:none;' : '' }}">
                            </div>
                        </div> --}}

                        <div class="btn-wrap mt-4">
                            <button class="btn btn-primary px-5" type="submit">SUBMIT</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @php
        $path = asset('public/ckfinder');
    @endphp
    <!-- CKEditor with CKFinder -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ckfinderPath = "{{ asset('ckfinder/') }}";

            if (document.getElementById('short_description')) {
                const shortEditor = CKEDITOR.replace('short_description');
                CKFinder.setupCKEditor(shortEditor, ckfinderPath);
            }

            if (document.getElementById('description')) {
                const fullEditor = CKEDITOR.replace('description');
                CKFinder.setupCKEditor(fullEditor, ckfinderPath);
            }
        });
    </script>



    <!-- JavaScript for Image Preview -->
    <script>
        function previewImage(input, previewId) {
            const file = input.files[0];
            const preview = document.getElementById(previewId);
            if (file) {
                const reader = new FileReader();
                reader.onload = () => {
                    preview.src = reader.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
