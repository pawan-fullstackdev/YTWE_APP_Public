import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../../services/api_service.dart';
import '../../widgets/base_screen.dart';
import '../../models/user_role.dart';
import '../../theme/app_colors.dart';
import '../../theme/app_text_styles.dart';
import '../../theme/app_dimensions.dart';

class CreateMeetingScreen extends StatefulWidget {
  const CreateMeetingScreen({super.key});

  @override
  State<CreateMeetingScreen> createState() => _CreateMeetingScreenState();
}

class _CreateMeetingScreenState extends State<CreateMeetingScreen> {
  final _formKey = GlobalKey<FormState>();
  final _topicController = TextEditingController();
  final _descriptionController = TextEditingController();
  final _guestEmailsController = TextEditingController();
  
  DateTime? _selectedDate;
  TimeOfDay? _selectedTime;
  String _selectedDuration = '45 Minutes';
  String _meetingType = 'one-time';
  bool _requireRegistration = false;
  bool _autoInviteSubscribers = false;
  bool _isLoading = false;

  final List<String> _durations = [
    '15 minutes',
    '30 minutes',
    '45 minutes',
    '1 hour',
    '1 hr 30 min',
    '2 hours',
    '3 hours',
    '4 hours',
  ];

  @override
  void dispose() {
    _topicController.dispose();
    _descriptionController.dispose();
    _guestEmailsController.dispose();
    super.dispose();
  }

  Future<void> _selectDate() async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: _selectedDate ?? DateTime.now(),
      firstDate: DateTime.now(),
      lastDate: DateTime.now().add(Duration(days: 365)),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: ColorScheme.light(
              primary: Color(0xFFD32F2F),
              onPrimary: Colors.white,
              onSurface: Color(0xFF2C2C2C),
            ),
          ),
          child: child!,
        );
      },
    );
    if (picked != null && picked != _selectedDate) {
      setState(() {
        _selectedDate = picked;
      });
    }
  }

  Future<void> _selectTime() async {
    final TimeOfDay? picked = await showTimePicker(
      context: context,
      initialTime: _selectedTime ?? TimeOfDay.now(),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: ColorScheme.light(
              primary: Color(0xFFD32F2F),
              onPrimary: Colors.white,
              onSurface: Color(0xFF2C2C2C),
            ),
          ),
          child: child!,
        );
      },
    );
    if (picked != null && picked != _selectedTime) {
      setState(() {
        _selectedTime = picked;
      });
    }
  }

  void _showDurationPicker() {
    showModalBottomSheet(
      context: context,
      backgroundColor: Colors.white,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (context) {
        return Container(
          padding: EdgeInsets.symmetric(vertical: 20),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Container(
                padding: EdgeInsets.all(16),
                color: Color(0xFF2196F3),
                child: Row(
                  children: [
                    Text(
                      'Select duration',
                      style: TextStyle(
                        fontSize: 20,
                        fontWeight: FontWeight.bold,
                        color: Colors.white,
                      ),
                    ),
                  ],
                ),
              ),
              Flexible(
                child: ListView.builder(
                  shrinkWrap: true,
                  itemCount: _durations.length,
                  itemBuilder: (context, index) {
                    final duration = _durations[index];
                    return ListTile(
                      title: Text(
                        duration,
                        style: TextStyle(
                          fontSize: 18,
                          color: Color(0xFF2C2C2C),
                        ),
                      ),
                      onTap: () {
                        setState(() {
                          _selectedDuration = duration;
                        });
                        Navigator.pop(context);
                      },
                    );
                  },
                ),
              ),
              Padding(
                padding: EdgeInsets.all(16),
                child: Text(
                  'Select duration',
                  style: TextStyle(
                    fontSize: 16,
                    color: Color(0xFF9E9E9E),
                  ),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  Future<void> _createMeeting() async {
    if (!_formKey.currentState!.validate()) {
      return;
    }

    if (_selectedDate == null || _selectedTime == null) {
      _showError('Please select date and time');
      return;
    }

    setState(() {
      _isLoading = true;
    });

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');

      if (token == null) {
        _showError('Please login again');
        return;
      }

      // Combine date and time
      final meetingDateTime = DateTime(
        _selectedDate!.year,
        _selectedDate!.month,
        _selectedDate!.day,
        _selectedTime!.hour,
        _selectedTime!.minute,
      );

      final response = await http.post(
        Uri.parse('${ApiService.baseUrl}/meetings'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: jsonEncode({
          'topic': _topicController.text,
          'description': _descriptionController.text,
          'start_time': meetingDateTime.toIso8601String(),
          'duration': _selectedDuration,
          'type': _meetingType,
          'require_registration': _requireRegistration,
          'auto_invite_subscribers': _autoInviteSubscribers,
          'guest_emails': _guestEmailsController.text,
        }),
      ).timeout(const Duration(seconds: 30));

      if (response.statusCode == 200 || response.statusCode == 201) {
        _showSuccess('Meeting created successfully');
        Navigator.pop(context, true); // Return true to indicate success
      } else {
        final data = jsonDecode(response.body);
        throw Exception(data['message'] ?? 'Failed to create meeting');
      }
    } catch (e) {
      _showError('Failed to create meeting: ${e.toString()}');
    } finally {
      setState(() {
        _isLoading = false;
      });
    }
  }

  void _showError(String message) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(message),
          backgroundColor: Colors.red,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  void _showSuccess(String message) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(message),
          backgroundColor: Colors.green,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return BaseScreen(
      role: UserRole.ADMIN,
      currentRoute: '/admin-create-meeting',
      title: 'Create Meeting',
      showBottomNav: false,
      backgroundColor: AppColors.background,
      child: Form(
        key: _formKey,
        child: SingleChildScrollView(
          padding: EdgeInsets.all(AppDimensions.paddingLarge),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Meeting Topic
              _buildSectionTitle('Meeting Topic'),
              SizedBox(height: AppDimensions.paddingSmall),
              TextFormField(
                controller: _topicController,
                decoration: InputDecoration(
                  hintText: 'e.g. Morning Vinyasa Flow',
                  filled: true,
                  fillColor: AppColors.surface,
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
                    borderSide: BorderSide.none,
                  ),
                  contentPadding: EdgeInsets.all(AppDimensions.paddingLarge),
                ),
                validator: (value) {
                  if (value == null || value.isEmpty) {
                    return 'Please enter meeting topic';
                  }
                  return null;
                },
              ),
              
              SizedBox(height: AppDimensions.paddingXLarge),
              
              // Description
              _buildSectionTitle('Description (Optional)'),
              SizedBox(height: 8),
              TextFormField(
                controller: _descriptionController,
                maxLines: 4,
                decoration: InputDecoration(
                  hintText: 'Add some details about this session...',
                  filled: true,
                  fillColor: Colors.white,
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                    borderSide: BorderSide.none,
                  ),
                  contentPadding: EdgeInsets.all(16),
                ),
              ),
              
              SizedBox(height: 20),
              
              // Date and Time
              Row(
                children: [
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        _buildSectionTitle('Date'),
                        SizedBox(height: 8),
                        InkWell(
                          onTap: _selectDate,
                          child: Container(
                            padding: EdgeInsets.all(16),
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Row(
                              children: [
                                Expanded(
                                  child: Text(
                                    _selectedDate == null
                                        ? 'mm/dd/yy'
                                        : '${_selectedDate!.month}/${_selectedDate!.day}/${_selectedDate!.year}',
                                    style: TextStyle(
                                      color: _selectedDate == null
                                          ? Color(0xFF9E9E9E)
                                          : Color(0xFF2C2C2C),
                                    ),
                                  ),
                                ),
                                Icon(Icons.calendar_today, color: Color(0xFF9E9E9E), size: 20),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                  SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        _buildSectionTitle('Time'),
                        SizedBox(height: 8),
                        InkWell(
                          onTap: _selectTime,
                          child: Container(
                            padding: EdgeInsets.all(16),
                            decoration: BoxDecoration(
                              color: Colors.white,
                              borderRadius: BorderRadius.circular(12),
                            ),
                            child: Row(
                              children: [
                                Expanded(
                                  child: Text(
                                    _selectedTime == null
                                        ? '--:-- --'
                                        : _selectedTime!.format(context),
                                    style: TextStyle(
                                      color: _selectedTime == null
                                          ? Color(0xFF9E9E9E)
                                          : Color(0xFF2C2C2C),
                                    ),
                                  ),
                                ),
                                Icon(Icons.access_time, color: Color(0xFF9E9E9E), size: 20),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),
                ],
              ),
              
              SizedBox(height: 20),
              
              // Duration
              _buildSectionTitle('Duration'),
              SizedBox(height: 8),
              InkWell(
                onTap: _showDurationPicker,
                child: Container(
                  padding: EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        _selectedDuration,
                        style: TextStyle(color: Color(0xFF2C2C2C)),
                      ),
                      Icon(Icons.arrow_drop_down, color: Color(0xFF9E9E9E)),
                    ],
                  ),
                ),
              ),
              
              SizedBox(height: 20),
              
              // Meeting Type
              _buildSectionTitle('Meeting Type'),
              SizedBox(height: 8),
              Container(
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Column(
                  children: [
                    RadioListTile<String>(
                      title: Text('One-Time Meeting'),
                      value: 'one-time',
                      groupValue: _meetingType,
                      activeColor: Color(0xFFD32F2F),
                      onChanged: (value) {
                        setState(() {
                          _meetingType = value!;
                        });
                      },
                    ),
                    Divider(height: 1),
                    RadioListTile<String>(
                      title: Text('Recurring Meeting'),
                      value: 'recurring',
                      groupValue: _meetingType,
                      activeColor: Color(0xFFD32F2F),
                      onChanged: (value) {
                        setState(() {
                          _meetingType = value!;
                        });
                      },
                    ),
                  ],
                ),
              ),
              
              SizedBox(height: 20),
              
              // Require Registration Form
              Container(
                padding: EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'Require Registration Form',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF2C2C2C),
                            ),
                          ),
                          SizedBox(height: 4),
                          Text(
                            'Collect details before joining',
                            style: TextStyle(
                              fontSize: 12,
                              color: Color(0xFF9E9E9E),
                            ),
                          ),
                        ],
                      ),
                    ),
                    Switch(
                      value: _requireRegistration,
                      activeColor: Color(0xFFD32F2F),
                      onChanged: (value) {
                        setState(() {
                          _requireRegistration = value;
                        });
                      },
                    ),
                  ],
                ),
              ),
              
              SizedBox(height: 12),
              
              // Auto-Invite Subscribers
              Container(
                padding: EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'Auto-Invite Subscribers',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF2C2C2C),
                            ),
                          ),
                          SizedBox(height: 4),
                          Text(
                            'Send invites to active list',
                            style: TextStyle(
                              fontSize: 12,
                              color: Color(0xFF9E9E9E),
                            ),
                          ),
                        ],
                      ),
                    ),
                    Switch(
                      value: _autoInviteSubscribers,
                      activeColor: Color(0xFFD32F2F),
                      onChanged: (value) {
                        setState(() {
                          _autoInviteSubscribers = value;
                        });
                      },
                    ),
                  ],
                ),
              ),
              
              SizedBox(height: 20),
              
              // Additional Guest Emails
              _buildSectionTitle('Additional Guest Emails'),
              SizedBox(height: 8),
              TextFormField(
                controller: _guestEmailsController,
                maxLines: 3,
                decoration: InputDecoration(
                  hintText: 'email@example.com,\nanother@example.com',
                  filled: true,
                  fillColor: Colors.white,
                  border: OutlineInputBorder(
                    borderRadius: BorderRadius.circular(12),
                    borderSide: BorderSide.none,
                  ),
                  contentPadding: EdgeInsets.all(16),
                ),
              ),
              
              SizedBox(height: 32),
              
              // Create Meeting Button
              SizedBox(
                width: double.infinity,
                height: 56,
                child: ElevatedButton(
                  onPressed: _isLoading ? null : _createMeeting,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Color(0xFFD32F2F),
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(28),
                    ),
                    elevation: 0,
                  ),
                  child: _isLoading
                      ? SizedBox(
                          width: 24,
                          height: 24,
                          child: CircularProgressIndicator(
                            color: Colors.white,
                            strokeWidth: 2,
                          ),
                        )
                      : Text(
                          'Create Meeting',
                          style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                ),
              ),
              
              SizedBox(height: 16),
              
              // Cancel Button
              SizedBox(
                width: double.infinity,
                height: 56,
                child: OutlinedButton(
                  onPressed: () => Navigator.pop(context),
                  style: OutlinedButton.styleFrom(
                    foregroundColor: Color(0xFFD32F2F),
                    side: BorderSide(color: Color(0xFFD32F2F), width: 2),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(28),
                    ),
                  ),
                  child: Text(
                    'Cancel',
                    style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ),
              ),
              
              SizedBox(height: 32),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildSectionTitle(String title) {
    return Text(
      title,
      style: AppTextStyles.h4,
    );
  }
}
